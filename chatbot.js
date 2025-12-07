async function sendMessage() {
  const input = document.getElementById("userInput");
  const message = input.value.trim();
  if (!message) return;

  addMessage(message, "user");
  input.value = "";

  try {
    const res = await fetch("gemini.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ message })
    });

    const data = await res.json();
    console.log("🔹 Raw Response:", data);

    const reply = data?.candidates?.[0]?.content?.parts?.[0]?.text || "⚠️ No reply";
    addMessage(reply, "bot");

  } catch (err) {
    console.error("❌ Error:", err);
    addMessage("⚠️ Server error. Please try again later.", "bot");
  }
}

function addMessage(text, sender) {
  const chatBody = document.getElementById("chatBody");
  const msgDiv = document.createElement("div");
  msgDiv.className = `message ${sender}-message`;
  msgDiv.textContent = text;
  chatBody.appendChild(msgDiv);
  chatBody.scrollTop = chatBody.scrollHeight;
}
