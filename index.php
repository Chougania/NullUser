<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>NullUser</title>
</head>
<body>
<h1>NullUser</h1>
<p class="subtitle">Un réseau social sans utilisateurs.</p>

<div id="messages"></div>

<script>
async function fetchComment() {
    const res = await fetch("/api/new_comment.php");
    const data = await res.json();
    const div = document.createElement("div");
    div.className = "msg";
    div.innerHTML = `<span class="author">${data.author}</span><p>${data.content}</p>`;
    const container = document.getElementById("messages");
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}

// Charger les 50 derniers messages au départ
fetchComment();

// Toutes les 30s
setInterval(fetchComment, 30000);
</script>
</body>
</html>
