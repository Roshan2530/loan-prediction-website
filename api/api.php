<?php
// api/api.php  (REDIRECT FLOW - NO JSON)

session_start();
require_once __DIR__ . "/db_api.php";

function clean_int($v) {
  if (!isset($v) || $v === "") return null;
  return (int)$v;
}
function clean_float($v) {
  if (!isset($v) || $v === "") return null;
  return (float)$v;
}
function clean_str($v) {
  return trim((string)$v);
}

function call_flask_predict($payload) {
  $url = "http://127.0.0.1:5000/predict";

  $ch = curl_init($url);
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_TIMEOUT => 8,
    CURLOPT_CONNECTTIMEOUT => 3,
  ]);

  $resp = curl_exec($ch);
  $err  = curl_error($ch);
  $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($resp === false) throw new Exception("Flask API cURL error: " . $err);
  if ($http < 200 || $http >= 300) throw new Exception("Flask API HTTP $http: " . $resp);

  $json = json_decode($resp, true);
  if (!is_array($json)) throw new Exception("Invalid JSON from Flask: " . $resp);

  return $json;
}

try {
  $in = $_POST; // normal form submit

  $full_name = clean_str($in["full_name"] ?? "");
  $email     = clean_str($in["email"] ?? "");

  $no_of_dependents = clean_int($in["no_of_dependents"] ?? null);
  $education        = clean_int($in["education"] ?? null);
  $self_employed    = clean_int($in["self_employed"] ?? null);
  $income_annum     = clean_float($in["income_annum"] ?? null);
  $loan_amount      = clean_float($in["loan_amount"] ?? null);
  $loan_term        = clean_int($in["loan_term"] ?? null);
  $cibil_score      = clean_int($in["cibil_score"] ?? null);
  $assets           = clean_float($in["assets"] ?? null);

  if ($full_name === "" || $email === "") throw new Exception("Full name and email are required.");

  $required = [$no_of_dependents,$education,$self_employed,$income_annum,$loan_amount,$loan_term,$cibil_score,$assets];
  foreach ($required as $v) if ($v === null) throw new Exception("All fields are required.");

  // payload to Flask
  $payload = [
    "full_name" => $full_name,
    "email" => $email,
    "no_of_dependents" => $no_of_dependents,
    "education" => $education,
    "self_employed" => $self_employed,
    "income_annum" => $income_annum,
    "loan_amount" => $loan_amount,
    "loan_term" => $loan_term,
    "cibil_score" => $cibil_score,
    "assets" => $assets
  ];

  $predRes = call_flask_predict($payload);

  $prediction = isset($predRes["prediction"]) ? (int)$predRes["prediction"] : null;
  $label      = isset($predRes["label"]) ? clean_str($predRes["label"]) : null;
  $prob       = isset($predRes["approval_probability"]) ? (float)$predRes["approval_probability"] : null;

  if ($prediction === null || $label === null || $prob === null) {
    throw new Exception("Flask response missing fields.");
  }

  // ✅ Insert into DB (DO NOT insert id)
  $conn = db();
  $stmt = $conn->prepare("
    INSERT INTO loan_applications
      (full_name, email,
       no_of_dependents, education, self_employed, income_annum, loan_amount,
       loan_term, cibil_score, assets,
       prediction, label, approval_probability)
    VALUES
      (?, ?,
       ?, ?, ?, ?, ?,
       ?, ?, ?,
       ?, ?, ?)
  ");

  // 13 values: s,s,i,i,i,d,d,i,i,d,i,s,d
  $stmt->bind_param(
    "ssiiiddiidisd",
    $full_name, $email,
    $no_of_dependents, $education, $self_employed,
    $income_annum, $loan_amount,
    $loan_term, $cibil_score, $assets,
    $prediction, $label, $prob
  );

  $stmt->execute();
  $app_id = $stmt->insert_id;

  $stmt->close();
  $conn->close();

  // ✅ Save result to session for prediction page
  $_SESSION["prediction_result"] = [
    "application_id" => $app_id,
    "full_name" => $full_name,
    "email" => $email,
    "label" => $label,
    "probability" => $prob
  ];

  // ✅ Redirect to result page
  header("Location: ../prediction.php");
  exit;

} catch (Throwable $e) {
  // store error in session and redirect back
  $_SESSION["prediction_error"] = $e->getMessage();
  header("Location: ../home.php#apply-loan");
  exit;
}