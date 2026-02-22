function refreshAppStats(){
  const rows = document.querySelectorAll("#appsBody tr");
  let pending=0, approved=0, rejected=0;

  rows.forEach(r => {
    const badge = r.querySelector(".badge");
    if(!badge) return;
    if(badge.classList.contains("pending")) pending++;
    if(badge.classList.contains("approved")) approved++;
    if(badge.classList.contains("rejected")) rejected++;
  });

  const total = rows.length;
  document.getElementById("totalApps").innerText = total;
  document.getElementById("pendingApps").innerText = pending;
  document.getElementById("approvedApps").innerText = approved;
  document.getElementById("rejectedApps").innerText = rejected;

  const rate = total ? (approved/total)*100 : 0;
  document.getElementById("approvedShare").innerText = rate.toFixed(0) + "%";
  document.getElementById("approvedFill").style.width = rate.toFixed(0) + "%";
}

function viewApp(appId){
  alert("Open details for " + appId);
}

document.addEventListener("DOMContentLoaded", refreshAppStats);
