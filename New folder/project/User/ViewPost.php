<?php
include("../Assets/Connection/Connection.php");
session_start();



?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  .like-icon {
    cursor: pointer;
    font-size: 20px;
    transition: color 0.3s;
  }
  .liked {
    color: red;
  }
  .not-liked {
    color: gray;
  }
  .like-count {
    margin-left: 5px;
    font-size: 14px;
  }
</style>

<body>
<form>
<h2 align="center">View Posts</h2>
<table border="1" align="center" cellpadding="10">
  <tr>
    <th>SINO</th>
    <th>Description</th>
    <th>File</th>
    <th>Action</th>
  </tr>

<?php
$i=0;
$sel = "SELECT * FROM tbl_post";
$row=$Con->query($sel);
while($data=$row->fetch_assoc()) {
    $i++;

    // Check if user has liked the post
    $likeCheckQry = "SELECT * FROM tbl_like WHERE student_id='".$_SESSION['uid']."' AND post_id='".$data['post_id']."'";
    $likeRes = $Con->query($likeCheckQry);
    $isLiked = $likeRes->num_rows > 0;

    // Count total likes
    $likeCountQry = "SELECT COUNT(*) AS like_count FROM tbl_like WHERE post_id='".$data['post_id']."'";
    $likeCountRes = $Con->query($likeCountQry);
    $likeCount = $likeCountRes->fetch_assoc()['like_count'];
?>
<tr>
  <td><?php echo $i; ?></td>
  <td><?php echo $data['post_description']; ?></td>
  <td>
    <?php if (!empty($data['post_file'])) { ?>
      <a href="../Assets/Files/UserPosts/<?php echo $data['post_file']; ?>">View File</a>
    <?php } else { echo "No File"; } ?>
  </td>
  <td>
    <a href="Comment.php?pid=<?php echo $data['post_id']; ?>">Comment</a><br>
    <div id="like_section_<?php echo $data['post_id']; ?>">
      <i class="fa fa-heart like-icon <?php echo $isLiked ? 'liked' : 'not-liked'; ?>"
         onclick="toggleLike(<?php echo $data['post_id']; ?>)"></i>
      <span class="like-count"><?php echo $likeCount; ?></span>
    </div>
  </td>
</tr>
<?php } ?>

</table>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function toggleLike(postId) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxLike.php?did=" + postId,
      success: function (response) {
        $("#like_section_" + postId).html(response);
      }
    });
  }
</script>


