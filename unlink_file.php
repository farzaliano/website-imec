<?php  

// Delete File
if (isset($_POST["path"]) && isset($_POST["file_name"])) {
	$link = $_POST["path"];
	$file_name = $_POST["file_name"];

	unlink($link.$file_name);
}
else
{
	header("Location: error");
    exit;
}

?>