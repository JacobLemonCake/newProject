//111
function toggleChat() {
    const chat = document.getElementById("chat-window");
    const isOpen = chat.style.display === "flex";

    chat.style.display = isOpen ? "none" : "flex";

    if (!isOpen) {
        loadMessages();
    }
}

// Format timestamp → "3:45 PM"
function formatTime(ts) {
    const d = new Date(ts);
    let h = d.getHours();
    let m = d.getMinutes().toString().padStart(2, "0");
    const ampm = h >= 12 ? "PM" : "AM";
    h = h % 12 || 12;
    return `${h}:${m} ${ampm}`;
}

function loadMessages() {
    fetch("../Websites/chat-load.php")
        .then(res => res.json())
        .then(data => {
            const box = document.getElementById("chat-messages");
            box.innerHTML = "";

            data.forEach(row => {

                // USER MESSAGE
                if (row.message && row.message.trim() !== "") {
                    box.innerHTML += `
                        <div style="margin-bottom:1em; line-height:1;">
                            <strong>You:</strong> ${row.message}<br>
                            <small style="color:gray; font-size:12px;">${formatTime(row.timestamp)}</small>
                        </div>
                    `;
                }

                // ADMIN MESSAGE
                if (row.admin_reply && row.admin_reply.trim() !== "") {
                    box.innerHTML += `
                        <div style="color:blue; margin-bottom:1em; line-height:1;">
                            <strong>Admin:</strong> ${row.admin_reply}<br>
                            <small style="color:gray; font-size:12px;">${formatTime(row.timestamp)}</small>
                        </div>
                    `;
                }
            });

            box.scrollTop = box.scrollHeight;
        });
}

document.getElementById("chat-form").addEventListener("submit", function (e) {
    e.preventDefault();

    let msg = document.getElementById("chat-input").value;
    if (msg.trim() === "") return;

    document.getElementById("chat-input").value = "";

    fetch("../Websites/chat-send.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "message=" + encodeURIComponent(msg)
    }).then(() => {
        loadMessages();
    });
});