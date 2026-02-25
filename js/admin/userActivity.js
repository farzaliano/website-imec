/*ADMIN ONLINE STATUS*/
setInterval(SetActiveStatus,30000);
function SetActiveStatus()
{
	$.post("../function/admin/updateActiveStatus.php",{
	},function(data){
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	}); 
}

/*CHECK ADMIN INACTIVITY*/
var t;
window.onload = resetTimer;
window.onmousemove = resetTimer;
window.onmousedown = resetTimer;
window.onclick = resetTimer;
window.onscroll = resetTimer;
window.onkeypress = resetTimer;

function logout() {
    window.location.replace("../i-mec-org/logoutInactive.php");
}

function resetTimer() {
	clearTimeout(t);
	t = setTimeout(logout, 300000); 
	//t = setTimeout(logout, 30000); 
}

$(document).ready(function () {
	SetActiveStatus();
});