<?php
include("../Assets/Connection/Connection.php");
session_start();


$Uid = isset($_SESSION['uid']) ? $_SESSION['uid'] : 0;

$student_query = "SELECT * FROM tbl_student s inner join tbl_course c on s.course_id=c.course_id
                  INNER JOIN tbl_department d on c.department_id = d.department_id WHERE student_id = $Uid";
$student_result = $Con->query($student_query);
$student_data = $student_result->fetch_assoc();
$deptId = $student_data['department_id'];

$selG = "SELECT * FROM tbl_chatgroup WHERE department_id = '$deptId'";
$resG = $Con->query($selG);
$rowg=$resG->fetch_assoc();

$GroupId=$rowg['chatgroup_id'];

$sel = "SELECT * FROM tbl_chatgroup WHERE chatgroup_id = '$GroupId'";
$res = $Con->query($sel);
if ($res->num_rows == 0) {
?>
    Group Not Found
<?php
    exit;
}
$Group = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Group Chat: <?php echo $Group["chatgroup_name"]; ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<style>
    body {
        background-color: #f0f2f5;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }
    .chat-container {
        width: 100%;
        max-width: 900px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 90vh;
        position: relative;
    }
    .chat-header {
        background: #0084ff;
        color: white;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .chat-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 500;
    }
    .chat-header .options {
        cursor: pointer;
        font-size: 20px;
    }
    .chat-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .chat-body::-webkit-scrollbar {
        width: 6px;
    }
    .chat-body::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.2);
        border-radius: 3px;
    }
    .message {
        max-width: 70%;
        padding: 8px 12px;
        border-radius: 8px;
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .message.sent {
        background: #dcf8c6;
        align-self: flex-end;
        margin-left: auto;
        border-bottom-right-radius: 2px;
    }
    .message.received {
        background: white;
        align-self: flex-start;
        border-bottom-left-radius: 2px;
        box-shadow: 0 1px 0.5px rgba(0, 0, 0, 0.13);
    }
    .message-content {
        word-break: break-word;
        font-size: 14px;
        line-height: 1.4;
    }
    .message-time {
        font-size: 11px;
        color: #667781;
        align-self: flex-end;
    }
    .message .delete-btn {
        display: none;
        position: absolute;
        top: 5px;
        right: 5px;
        cursor: pointer;
        color: #ff4444;
        font-size: 14px;
    }
    .message.sent:hover .delete-btn {
        display: block;
    }
    .file-preview {
        margin-top: 8px;
        max-width: 200px;
    }
    .file-preview img {
        max-width: 100%;
        border-radius: 8px;
    }
    .date-divider {
        text-align: center;
        color: #667781;
        font-size: 12px;
        margin: 15px 0;
        background: rgba(255, 255, 255, 0.8);
        padding: 5px;
        border-radius: 5px;
        width: fit-content;
        margin-left: auto;
        margin-right: auto;
    }
    .chat-footer {
        padding: 10px 20px;
        background: #f0f2f5;
        display: flex;
        align-items: center;
        gap: 10px;
        border-top: 1px solid #d9d9d9;
    }
    .message-input {
        flex: 1;
        padding: 10px 15px;
        border: none;
        border-radius: 20px;
        background: white;
        font-size: 14px;
        outline: none;
    }
    .send-btn, .attach-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 20px;
        color: #0084ff;
    }
    .send-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .options-menu {
        display: none;
        position: absolute;
        right: 20px;
        top: 60px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        z-index: 100;
    }
    .options-menu a {
        display: block;
        padding: 10px 20px;
        color: #333;
        text-decoration: none;
        font-size: 14px;
    }
    .options-menu a:hover {
        background: #f0f2f5;
    }
    .loader {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }
    .loader::after {
        content: '';
        width: 40px;
        height: 40px;
        border: 4px solid #0084ff;
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    @media (max-width: 600px) {
        .chat-container {
            height: 100vh;
            border-radius: 0;
        }
        .message {
            max-width: 80%;
        }
    }
</style>
</head>
<body>
    <div class="loader" id="loader"></div>
    <div class="chat-container">
        <div class="chat-header">
            <div class="user-info">
                <h3><?php echo $Group["chatgroup_name"]; ?></h3>
                <input type="hidden" id="groupId" value="<?php echo $GroupId; ?>">
            </div>
            <i class="fas fa-ellipsis-v options" onclick="toggleOptions()"></i>
        </div>
        <div class="options-menu" id="optionsMenu">
            <a href="#" onclick="clearChat()"><i class="fas fa-broom"></i> Clear Chat</a>
        </div>
        <div class="chat-body" id="chatBody"></div>
        <div class="chat-footer">
            <label for="fileInput">
                <i class="fas fa-paperclip attach-btn"></i>
            </label>
            <input type="file" id="fileInput" style="display: none;" onchange="previewFile()">
            <input type="text" class="message-input" id="messageInput" placeholder="Type a message..." autocomplete="off" />
            <button class="send-btn" id="sendBtn" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
            <div id="filePreview" class="file-preview"></div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const GroupId = "<?php echo $GroupId; ?>";
        const Uid = "<?php echo $Uid; ?>";
        let isSending = false;
        let isUserScrolling = false;
        let isInitialLoad = true;

        // Detect user scrolling to top
        $('#chatBody').on('scroll', function() {
            if ($(this).scrollTop() < 100) {
                isUserScrolling = true;
            } else if ($(this).scrollTop() + $(this).innerHeight() >= $(this)[0].scrollHeight - 100) {
                isUserScrolling = false;
            }
        });

        function loadMessages() {
            const chatBody = document.getElementById("chatBody");
            const oldScrollHeight = chatBody.scrollHeight;
            const isScrolledToBottom = chatBody.scrollHeight - chatBody.scrollTop <= chatBody.clientHeight + 5;

            $.ajax({
                url: "../Assets/Ajaxpages/GroupChatLoad.php",
                method: "GET",
                data: { gid: GroupId },
                success: function(data) {
                    const oldScrollTop = chatBody.scrollTop;
                    $('#chatBody').html(data);
                    const newScrollHeight = chatBody.scrollHeight;

                    if (isInitialLoad || (!isUserScrolling && isScrolledToBottom)) {
                        chatBody.scrollTop = newScrollHeight;
                        isInitialLoad = false;
                    } else {
                        chatBody.scrollTop = oldScrollTop + (newScrollHeight - oldScrollHeight);
                    }
                }
            });
        }

        function sendMessage() {
            if (isSending) return;
            isSending = true;
            const sendBtn = document.getElementById("sendBtn");
            sendBtn.disabled = true;

            const message = document.getElementById("messageInput").value.trim();
            const fileInput = document.getElementById("fileInput");
            const file = fileInput.files[0];

            if (!message && !file) {
                isSending = false;
                sendBtn.disabled = false;
                return;
            }

            const formData = new FormData();
            formData.append("message", message);
            formData.append("gid", GroupId);
            if (file) formData.append("file", file);

            $.ajax({
                url: "../Assets/Ajaxpages/AjaxGroupChat.php",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: () => document.getElementById("loader").style.display = "flex",
                success: function(response) {
                    document.getElementById("messageInput").value = "";
                    document.getElementById("fileInput").value = "";
                    document.getElementById("filePreview").innerHTML = "";
                    loadMessages();
                },
                complete: function() {
                    isSending = false;
                    sendBtn.disabled = false;
                    document.getElementById("loader").style.display = "none";
                }
            });
        }

        function previewFile() {
            const file = document.getElementById("fileInput").files[0];
            const preview = document.getElementById("filePreview");
            preview.innerHTML = "";
            if (file) {
                if (file.type.startsWith('image/')) {
                    const img = document.createElement("img");
                    img.src = URL.createObjectURL(file);
                    img.className = "file-preview";
                    preview.appendChild(img);
                } else {
                    preview.innerHTML = `<p>Selected: ${file.name}</p>`;
                }
            }
        }

        function deleteMessage(chatId) {
            if (confirm("Delete this message?")) {
                $.ajax({
                    url: "../Assets/Ajaxpages/AjaxGroupChat.php",
                    method: "GET",
                    data: { action: "delete", chat_id: chatId },
                    success: function() {
                        loadMessages();
                    }
                });
            }
        }

        function clearChat() {
            if (confirm("Clear all your messages in this group?")) {
                $.ajax({
                    url: "../Assets/Ajaxpages/AjaxGroupChat.php",
                    method: "GET",
                    data: { action: "clear", gid: GroupId },
                    success: function() {
                        loadMessages();
                    }
                });
            }
        }

        function toggleOptions() {
            const menu = document.getElementById("optionsMenu");
            menu.style.display = menu.style.display === "none" ? "block" : "none";
        }

        // Auto-load messages every second
        loadMessages();
        setInterval(loadMessages, 1000);

        // Send message on Enter key
        $('#messageInput').on('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
                e.preventDefault();
            }
        });

        // Close options menu when clicking outside
        document.addEventListener("click", (e) => {
            const optionsMenu = document.getElementById("optionsMenu");
            if (!e.target.closest(".options") && !e.target.closest(".options-menu")) {
                optionsMenu.style.display = "none";
            }
        });
    </script>
</body>
</html>