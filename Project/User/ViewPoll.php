<?php
include("../Assets/Connection/Connection.php");
session_start();


$studentId = $_SESSION['uid'];

if (isset($_POST['pollchoice'])) {
    $pollchoiceId = $_POST['pollchoice'];
    
    $checkQuery = "SELECT pollhead_id FROM tbl_pollchoice WHERE pollchoice_id = '$pollchoiceId'";
    $result = $Con->query($checkQuery);
    
    if ($result && $result->num_rows > 0) {
        $pollheadId = $result->fetch_assoc()['pollhead_id'];
        
        $checkVote = "SELECT * FROM tbl_studentchoice WHERE student_id = '$studentId' AND pollhead_id = '$pollheadId'";
        $voteResult = $Con->query($checkVote);

        if ($voteResult && $voteResult->num_rows == 0) {
            $insert = "INSERT INTO tbl_studentchoice (pollchoice_id, pollhead_id, student_id)
                       VALUES ('$pollchoiceId', '$pollheadId', '$studentId')";
            $Con->query($insert);
            ?>
            <script>
                alert('Your vote has been submitted!');
                window.location.reload();
            </script>
            <?php
        } else {
            ?>
            <script>
                alert('You have already voted in this poll.');
                window.location.reload();
            </script>
            <?php
        }
    }
}

$pollQuery = "SELECT * FROM tbl_pollhead";
$polls = $Con->query($pollQuery);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Poll Page</title>
    <style>
        .poll-box {
            width: 60%;
            margin: 30px auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 0 10px #ddd;
        }
        .poll-question {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .poll-choice {
            margin: 8px 0;
        }
        .poll-results {
            margin-top: 10px;
        }
        .result-bar {
            height: 10px;
            background-color: #4caf50;
            display: inline-block;
        }
        .percentage {
            font-size: 12px;
            margin-left: 8px;
        }
        input[type="submit"] {
            margin-top: 10px;
            padding: 8px 15px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<h2 align="center">Student Polls</h2>
<?php
if ($polls->num_rows > 0) {
    while ($poll = $polls->fetch_assoc()) {
        $pollheadId = $poll['pollhead_id'];
        $pollDetails = $poll['pollhead_details'];
        $choiceQuery = "SELECT * FROM tbl_pollchoice WHERE pollhead_id = '$pollheadId'";
        $choices = $Con->query($choiceQuery);
        $checkVote = "SELECT * FROM tbl_studentchoice WHERE student_id = '$studentId' AND pollhead_id = '$pollheadId'";
        $hasVoted = $Con->query($checkVote)->num_rows > 0;
        $totalVotesQuery = "SELECT COUNT(*) AS total FROM tbl_studentchoice WHERE pollhead_id = '$pollheadId'";
        $totalVotesResult = $Con->query($totalVotesQuery);
        $totalVotes = $totalVotesResult->fetch_assoc()['total'];
?>
        <div class="poll-box">
            <div class="poll-question"><?php echo $pollDetails; ?></div>

            <?php if (!$hasVoted) { ?>
                <form method="post" action="">
                    <?php while ($choice = $choices->fetch_assoc()) { ?>
                        <div class="poll-choice">
                            <label>
                                <input type="radio" name="pollchoice" value="<?php echo $choice['pollchoice_id']; ?>" required>
                                <?php echo $choice['pollchoice_value']; ?>
                            </label>
                        </div>
                    <?php } ?>
                    <input type="submit" value="Vote">
                </form>
            <?php } else { ?>
                <div class="poll-results">
                    <?php
                    $choices = $Con->query($choiceQuery); 
                    while ($choice = $choices->fetch_assoc()) {
                        $choiceId = $choice['pollchoice_id'];
                        $choiceText = $choice['pollchoice_value'];

                        $voteCountQuery = "SELECT COUNT(*) AS count FROM tbl_studentchoice WHERE pollchoice_id = '$choiceId'";
                        $voteCountResult = $Con->query($voteCountQuery);
                        $voteCount = $voteCountResult->fetch_assoc()['count'];

                        $percentage = $totalVotes > 0 ? round(($voteCount / $totalVotes) * 100) : 0;
                    ?>
                        <div class="poll-choice">
                            <?php echo $choiceText; ?> — <?php echo $voteCount; ?> votes
                            <div class="result-bar" style="width: <?php echo $percentage; ?>%;"></div>
                            <span class="percentage"><?php echo $percentage; ?>%</span>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
<?php 
    }
} else {
    ?>
    <h3 align="center">No active polls at this time.</h3>
    <?php
}
?>
</body>
</html>
