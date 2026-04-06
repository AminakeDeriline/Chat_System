

<?php

include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$my_id = $_SESSION['user_id'];
$my_username = $_SESSION['username'];

// Handle sending message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message']) && isset($_GET['chat_with'])) {
    $receiver_id = (int)$_GET['chat_with'];
    $message_text = trim($_POST['message']);
    
    if (!empty($message_text) && $receiver_id != $my_id) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $my_id, $receiver_id, $message_text);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: chat.php?chat_with=" . $receiver_id);
    exit;
}

// Get current chat partner
$current_chat = isset($_GET['chat_with']) ? (int)$_GET['chat_with'] : 0;
$partner = null;
if ($current_chat > 0) {
    $stmt = $conn->prepare("SELECT id, username FROM users WHERE id = ? AND id != ?");
    $stmt->bind_param("ii", $current_chat, $my_id);
    $stmt->execute();
    $partner = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Get all users for sidebar
$stmt = $conn->prepare("SELECT id, username FROM users WHERE id != ? ORDER BY username");
$stmt->bind_param("i", $my_id);
$stmt->execute();
$all_users = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EchoChat</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        
        :root {
            --primary: #00a884;
            --sidebar: #202c33;
            --chat-bg: #0f1721;
            --own-msg: #005c4b;
            --other-msg: #2a3942;
            --text: #e9edef;
        }
        
        * { margin:0; padding:0; box-sizing:border-box; }
        body { 
            font-family:'Inter', sans-serif; 
            background:#111b21; 
            color:var(--text); 
            height:100vh; 
            overflow:hidden; 
        }
        
        .chat-wrapper { display:flex; height:100vh; }
        
        /* Sidebar */
        .sidebar {
            width: 340px; 
            background: var(--sidebar); 
            border-right: 1px solid #2a3942;
            display: flex; 
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 16px 20px; 
            background: #202c33; 
            border-bottom: 1px solid #2a3942;
            display: flex; 
            align-items: center; 
            justify-content: space-between;
        }
        
        .avatar {
            width: 40px; 
            height: 40px; 
            background: var(--primary); 
            color: #fff; 
            border-radius: 50%;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-weight: 600; 
            font-size: 18px;
        }
        
        .contact-list { 
            flex: 1; 
            overflow-y: auto; 
            padding: 12px; 
        }
        
        .contact-item {
            display: flex; 
            align-items: center; 
            padding: 14px 16px; 
            border-radius: 16px; 
            margin-bottom: 6px; 
            cursor: pointer;
            text-decoration: none !important;   /* No underline */
            color: #e9edef;
            transition: all 0.2s;
        }
        
        .contact-item:hover {
            background: #2a3942;
        }
        
        .contact-item.active {
            background: var(--primary);
            color: #fff;
        }
        
        .contact-name {
            font-weight: 500;
            font-size: 16.5px;
            color: #e9edef;           /* Bright readable text */
            text-decoration: none;    /* Ensure no underline */
        }
        
        /* Main Chat */
        .chat-main { flex:1; display:flex; flex-direction:column; background:var(--chat-bg); }
        
        .chat-header {
            padding: 16px 24px; 
            background: #202c33; 
            border-bottom: 1px solid #2a3942;
            display: flex; 
            align-items: center; 
            gap: 14px;
        }
        
        .chat-body {
            flex: 1; 
            padding: 24px; 
            overflow-y: auto; 
            display: flex; 
            flex-direction: column; 
            gap: 12px;
        }
        
        .message {
            max-width: 65%; 
            padding: 12px 18px; 
            border-radius: 18px; 
            font-size: 15.5px;
            line-height: 1.45;
        }
        
        .message.own {
            align-self: flex-end; 
            background: var(--own-msg); 
            border-bottom-right-radius: 4px; 
            color: #fff;
        }
        
        .message.other {
            align-self: flex-start; 
            background: var(--other-msg); 
            border-bottom-left-radius: 4px;
        }
        
        .message-time {
            font-size: 11px; 
            opacity: 0.75; 
            margin-top: 4px; 
            text-align: right;
        }
        
        .chat-footer {
            padding: 16px 24px; 
            background: #202c33; 
            border-top: 1px solid #2a3942;
        }
        
        .message-input {
            display: flex; 
            align-items: center; 
            gap: 12px; 
            background: #2a3942; 
            border-radius: 9999px; 
            padding: 8px 12px;
        }
        
        .message-input input {
            flex: 1; 
            background: transparent; 
            border: none; 
            outline: none; 
            color: var(--text); 
            font-size: 16px;
            padding: 8px 16px;
        }
        
        .message-input button {
            background: var(--primary); 
            color: #fff; 
            border: none; 
            width: 48px; 
            height: 48px; 
            border-radius: 50%; 
            cursor: pointer;
            font-size: 20px;
        }
        
        .empty-chat {
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            text-align: center; 
            color: #8696a0;
        }
    </style>
</head>
<body>
    <div class="chat-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="avatar"><?= strtoupper(substr($my_username, 0, 1)) ?></div>
                    <div style="font-weight:600;"><?= htmlspecialchars($my_username) ?></div>
                </div>
                <a href="logout.php" style="color:#8696a0; text-decoration:none;">Logout</a>
            </div>
            
            <div style="padding:16px 20px; color:#00a884; font-weight:500;">Registered Members</div>
            
            <div class="contact-list">
                <?php while($user = $all_users->fetch_assoc()): ?>
                    <a href="chat.php?chat_with=<?= $user['id'] ?>" 
                       class="contact-item <?= ($current_chat == $user['id']) ? 'active' : '' ?>">
                        <div class="avatar"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
                        <div style="margin-left:14px;">
                            <div class="contact-name"><?= htmlspecialchars($user['username']) ?></div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
        
        <!-- Main Chat -->
        <div class="chat-main">
            <?php if ($partner): ?>
                <div class="chat-header">
                    <div class="avatar"><?= strtoupper(substr($partner['username'], 0, 1)) ?></div>
                    <div style="font-weight:600;"><?= htmlspecialchars($partner['username']) ?></div>
                </div>
                
                <div class="chat-body">
                    <?php
                    $msg_stmt = $conn->prepare("
                        SELECT m.message, m.timestamp, m.sender_id 
                        FROM messages m 
                        WHERE (sender_id = ? AND receiver_id = ?) 
                           OR (sender_id = ? AND receiver_id = ?)
                        ORDER BY timestamp ASC
                    ");
                    $msg_stmt->bind_param("iiii", $my_id, $current_chat, $current_chat, $my_id);
                    $msg_stmt->execute();
                    $messages = $msg_stmt->get_result();
                    
                    if ($messages->num_rows == 0): ?>
                        <div class="empty-chat">
                            <p>No messages yet.<br>Say hello to <?= htmlspecialchars($partner['username']) ?> 👋</p>
                        </div>
                    <?php else: 
                        while ($msg = $messages->fetch_assoc()):
                            $is_own = ($msg['sender_id'] == $my_id);
                    ?>
                        <div class="message <?= $is_own ? 'own' : 'other' ?>">
                            <?= nl2br(htmlspecialchars($msg['message'])) ?>
                            <div class="message-time"><?= date('H:i', strtotime($msg['timestamp'])) ?></div>
                        </div>
                    <?php 
                        endwhile;
                    endif; ?>
                </div>
                
                <div class="chat-footer">
                    <form method="POST" action="chat.php?chat_with=<?= $current_chat ?>">
                        <div class="message-input">
                            <input type="text" name="message" placeholder="Type your message here..." required autofocus>
                            <button type="submit">↑</button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="empty-chat">
                    <h2>Welcome to EchoChat</h2>
                    <p>Select any registered member from the left to start chatting</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>