// 11111
//
let currentUser = null;

// Format timestamp
function formatTime(ts) {
    const d = new Date(ts);
    let h = d.getHours();
    let m = d.getMinutes().toString().padStart(2, "0");
    const ampm = h >= 12 ? "PM" : "AM";
    h = h % 12 || 12;
    return `${h}:${m} ${ampm}`;
}

// Load user list
function loadUsers() {
    fetch("chat-get-users.php")
        .then(res => res.json())
        .then(data => {
            let list = document.getElementById("user-list");
            list.innerHTML = "";

            data.forEach(user => {
                let name = user.users_fname + " " + user.users_lname;
                let unread = user.unread > 0 ? ` <span class="badge bg-danger">${user.unread}</span>` : "";

                // FIXED IMAGE PATH
                let img = (user.profile_image && user.profile_image !== "")
                    ? `../Profile/${user.profile_image}`   // adjust if needed
                    : `../Profile/placeholder-pf.png`;

                list.innerHTML += `
                    <button class="list-group-item list-group-item-action d-flex align-items-center"
                            onclick="openChat(${user.users_id}, '${name}')">

                        <img src="${img}"
                             class="rounded-circle me-2"
                             width="40"
                             height="40"
                             style="object-fit: cover;">

                        <span>${name}${unread}</span>
                    </button>
                `;
            });
        });
}

// Open chat with selected user
function openChat(userId, name) {
    currentUser = userId;
    document.getElementById("chat-title").innerHTML = name;
    document.getElementById("admin-chat-form").style.display = "block";
    loadMessages();
}

// Load chat messages
function loadMessages() {
    if (!currentUser) return;

    fetch("chat-get-messages.php?user_id=" + currentUser)
        .then(res => res.json())
        .then(data => {
            let box = document.getElementById("chat-box");
            box.innerHTML = "";

            data.forEach(msg => {
                if (msg.message) {
                    box.innerHTML += `
                        <div class="message-user">
                            <strong>User:</strong> ${msg.message}<br>
                            <small class="text-muted">${formatTime(msg.timestamp)}</small>
                        </div>
                        <hr>
                    `;
                }

                if (msg.admin_reply) {
                    box.innerHTML += `
                        <div class="message-admin">
                            <strong>Admin:</strong> ${msg.admin_reply}<br>
                            <small class="text-muted">${formatTime(msg.timestamp)}</small>
                        </div>
                        <hr>
                    `;
                }
            });

            box.scrollTop = box.scrollHeight;
        });
}

// Send admin reply
document.getElementById("admin-chat-form").addEventListener("submit", function(e) {
    e.preventDefault();

    let reply = document.getElementById("admin-input").value;
    if (reply.trim() === "") return;

    fetch("chat-admin-send.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "user_id=" + currentUser + "&reply=" + encodeURIComponent(reply)
    }).then(() => {
        document.getElementById("admin-input").value = "";
        loadMessages();
        loadUsers();
    });
});

// Auto-refresh users
setInterval(loadUsers, 5000);

loadUsers();