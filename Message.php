<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Hospital Chat</title>
  <link rel="stylesheet" href="messagestyle.css"/>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>

<body>
    <?php require 'Header.php'; ?>
    <main>
    <?php require 'Menu.php'; ?>   
  <div class="sidebar1">
    <h3>Operating Room</h3>
    <ul class="chat-list">
      <li data-user="or_manager">
        <i class="fa-solid fa-user-nurse"></i>
        <span>OR Nurse Manager</span>
      </li>
      <li data-user="surgical_coordinator">
        <i class="fa-solid fa-user-md"></i>
        <span>Surgical Coordinator</span>
      </li>
      <li data-user="assistant_nurse">
        <i class="fa-solid fa-user-nurse"></i>
        <span>Assistant Nurse</span>
      </li>
    </ul>

    <h3>ICU</h3>
    <ul class="chat-list">
      <li data-user="icu_charge">
        <i class="fa-solid fa-hospital-user"></i>
        <span>ICU Charge Nurse</span>
      </li>
      <li data-user="icu_supervisor">
        <i class="fa-solid fa-user-shield"></i>
        <span>ICU Supervisor</span>
      </li>
    </ul>
  </div>
</body>


  <div class="chat-section">
    <div class="chat-header">
      <h2 id="chat-title">Select a Chat</h2>
      <button class="dark-toggle" title="Toggle dark mode">🌙</button>
    </div>

    <div class="messages" id="messages">
      <p class="placeholder">👈 Select a chat from the sidebar</p>
    </div>

    <div class="quick-replies">
      <button>Noted</button>
      <button>On my way</button>
      <button>Will check</button>
      <button>Thanks</button>
    </div>

    <div class="chat-input">
      <input type="text" id="chat-input" placeholder="Write a message..." disabled>
      <button id="send-btn" disabled>Send</button>
    </div>
  </div>
</main>

  <script>
    const chats = {
      or_manager: [
        { sender: "Diana", text: "Hello, checking the schedule.", side: "left" },
        { sender: "Robert", text: "[Dashboard Image]", side: "left" },
        { sender: "You", text: "Received, thank you.", side: "right" }
      ],
      surgical_coordinator: [
        { sender: "Coordinator", text: "We have a new surgery at 3 PM.", side: "left" }
      ],
      assistant_nurse: [
        { sender: "Assistant Nurse", text: "Supplies are ready.", side: "left" }
      ],
      icu_charge: [
        { sender: "ICU Charge Nurse", text: "Patient update required.", side: "left" }
      ],
      icu_supervisor: [
        { sender: "Supervisor", text: "Staff meeting at 5 PM.", side: "left" }
      ]
    };

    let currentChat = null;

    const chatTitle = document.getElementById("chat-title");
    const messagesDiv = document.getElementById("messages");
    const input = document.getElementById("chat-input");
    const sendBtn = document.getElementById("send-btn");

    function bubbleHTML(msg) {
      return `
        <div class="msg ${msg.side === "right" ? "msg-right" : "msg-left"}">
          <p><strong>${msg.sender}:</strong> ${msg.text}</p>
        </div>`;
    }

    function loadChat(userKey, displayName) {
      currentChat = userKey;
      chatTitle.textContent = displayName;
      input.disabled = false;
      input.placeholder = "Message " + displayName + "…";
      sendBtn.disabled = true;

      messagesDiv.innerHTML = "";
      chats[userKey].forEach(msg => {
        messagesDiv.insertAdjacentHTML("beforeend", bubbleHTML(msg));
      });
      messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    // Sidebar active state + load
    const listItems = document.querySelectorAll(".chat-list li");
    listItems.forEach(li => {
      li.addEventListener("click", () => {
        listItems.forEach(i => i.classList.remove("active"));
        li.classList.add("active");
        const userKey = li.getAttribute("data-user");
        const displayName = li.innerText.trim();
        loadChat(userKey, displayName);
      });
    });

    // Send
    sendBtn.addEventListener("click", () => {
      if (!input.value.trim() || !currentChat) return;
      const newMsg = { sender: "You", text: input.value.trim(), side: "right" };
      chats[currentChat].push(newMsg);
      messagesDiv.insertAdjacentHTML("beforeend", bubbleHTML(newMsg));
      messagesDiv.scrollTop = messagesDiv.scrollHeight;
      input.value = "";
      sendBtn.disabled = true;
      input.focus();
    });

    // Enter to send
    input.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        e.preventDefault();
        sendBtn.click();
      }
    });

    // Enable/disable send
    input.addEventListener("input", () => {
      sendBtn.disabled = !input.value.trim();
    });

    // Quick replies
    document.querySelectorAll(".quick-replies button").forEach(btn => {
      btn.addEventListener("click", () => {
        if (!currentChat) return;
        const newMsg = { sender: "You", text: btn.textContent, side: "right" };
        chats[currentChat].push(newMsg);
        messagesDiv.insertAdjacentHTML("beforeend", bubbleHTML(newMsg));
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
      });
    });

    // Dark mode
    document.querySelector(".dark-toggle").addEventListener("click", () => {
      document.body.classList.toggle("dark");
    });
  </script>
</body>
</html>