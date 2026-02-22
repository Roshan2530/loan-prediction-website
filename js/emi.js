function calcEMI(){
  const P = parseFloat(document.getElementById("loanAmount").value);
  const annualRate = parseFloat(document.getElementById("interestRate").value);
  const N = parseFloat(document.getElementById("loanTenure").value);

  if(!P || !annualRate || !N){
    alert("Please fill all fields.");
    return;
  }

  const R = annualRate / 12 / 100;

  const emi = (P * R * Math.pow(1 + R, N)) / (Math.pow(1 + R, N) - 1);
  const totalPay = emi * N;
  const totalInterest = totalPay - P;

  document.getElementById("emiText").innerText = emi.toFixed(2);
  document.getElementById("interestText").innerText = totalInterest.toFixed(2);
  document.getElementById("totalText").innerText = totalPay.toFixed(2);

  // Interest share %
  const share = (totalInterest / totalPay) * 100;
  document.getElementById("interestShare").innerText = share.toFixed(1) + "%";
  document.getElementById("interestFill").style.width = Math.min(100, share).toFixed(0) + "%";
}

function resetEmi(){
  document.getElementById("emiText").innerText = "--";
  document.getElementById("interestText").innerText = "--";
  document.getElementById("totalText").innerText = "--";
  document.getElementById("interestShare").innerText = "--%";
  document.getElementById("interestFill").style.width = "0%";
}
