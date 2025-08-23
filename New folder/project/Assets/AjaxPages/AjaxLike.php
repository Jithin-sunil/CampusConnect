<?php
include("../Connection/Connection.php");
session_start();

$studentId = $_SESSION['uid'];
$postId = $_GET['did'];

$checkQry = "SELECT * FROM tbl_like WHERE student_id='$studentId' AND post_id='$postId'";
$res = $Con->query($checkQry);

if ($res->num_rows > 0) {
   
    $Con->query("DELETE FROM tbl_like WHERE student_id='$studentId' AND post_id='$postId'");
    $isLiked = false;
} else {
	
    $Con->query("INSERT INTO tbl_like (student_id, post_id) VALUES ('$studentId', '$postId')");
    $isLiked = true;
}

$likeCountQry = "SELECT COUNT(*) AS like_count FROM tbl_like WHERE post_id='$postId'";
$likeCountRes = $Con->query($likeCountQry);
$likeCount = $likeCountRes->fetch_assoc()['like_count'];

echo '<i class="fa fa-heart like-icon '.($isLiked ? 'liked' : 'not-liked').'" onclick="toggleLike('.$postId.')"></i>
      <span class="like-count">'.$likeCount.'</span>';
?>
