<?php
session_start();
include "db.php";
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shop Nova Assistant</title>
<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    height: 100vh;
    /* background: linear-gradient(135deg, #ff9a9dd2, #fad0c4); */
    display: flex;
    justify-content: center;
    align-items: center;
    background-image: url(images/bg2.jpeg);
    background-size: cover;
  }

  .chat-container {
    width: 95%;
    max-width: 900px;
    height: 90vh;
    display: flex;
    flex-direction: column;
    background: rgba(255,255,255,0.15);
    border-radius: 20px;
    backdrop-filter: blur(20px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
    overflow: hidden;
  }

  .chat-header {
    padding: 20px;
    text-align: center;
    font-weight: bold;
    font-size: 24px;
    color: #fff;
    backdrop-filter: blur(10px);
  }

  .chat-body {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
  }

  .message {
    padding: 15px 20px;
    border-radius: 25px;
    max-width: 70%;
    font-size: 16px;
    line-height: 1.5;
    word-wrap: break-word;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    position: relative;
    color: #fff;
    animation: fadeIn 0.3s ease-in-out;
  }

  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(10px);}
    to {opacity: 1; transform: translateY(0);}
  }

  .user-message {
    align-self: flex-end;
    background: rgba(255,255,255,0.25);
    color: #222;
    border-top-right-radius: 5px;
  }

  .bot-message {
    align-self: flex-start;
    background: rgba(255,255,255,0.15);
    border-top-left-radius: 5px;
  }

  .typing-indicator {
    display: flex;
    align-items: center;
    gap: 5px;
  }

  .typing-dot {
    width: 8px;
    height: 8px;
    background: #fff;
    border-radius: 50%;
    animation: blink 1s infinite;
  }

  .typing-dot:nth-child(2) { animation-delay: 0.2s; }
  .typing-dot:nth-child(3) { animation-delay: 0.4s; }

  @keyframes blink {
    0%, 80%, 100% { opacity: 0; }
    40% { opacity: 1; }
  }

  .chat-footer {
    display: flex;
    padding: 15px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
  }

  .chat-footer input {
    flex: 1;
    padding: 15px 20px;
    border-radius: 30px;
    border: none;
    outline: none;
    font-size: 16px;
    background: rgba(255,255,255,0.3);
    color: #222;
  }

  .chat-footer button {
    margin-left: 15px;
    padding: 15px 20px;
    border: none;
    border-radius: 50%;
    background: #ff6a95;
    color: #fff;
    font-size: 18px;
    cursor: pointer;
    transition: 0.3s;
  }

  .chat-footer button:hover {
    background: #ff497d;
  }

  .chat-body::-webkit-scrollbar {
    width: 6px;
  }

  .chat-body::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,0.2);
    border-radius: 3px;
  }

  .chat-body::-webkit-scrollbar-track {
    background: transparent;
  }
</style>
</head>
<body>
<?php include 'preloader.php'; ?>

<div class="chat-container">
  <div class="chat-header" style="color: rgb(129, 22, 40);">🛍️ Shop Nova Assistant</div>
  <div class="chat-body" id="chatBody"></div>
  <div class="chat-footer">
  <input type="text" id="userInput" placeholder="Type your message..." onkeydown="if(event.key==='Enter'){sendMessage()}">
  <button onclick="startDictation()" title="Speak" style="background-color: rgb(129, 22, 40); margin-left:10px;">🎤</button>
  <button onclick="sendMessage()" style="background-color: rgb(129, 22, 40); margin-left:10px;">➤</button>
</div>

<script>
const chatBody = document.getElementById("chatBody");
const userInput = document.getElementById("userInput");

function addMessage(text, className){
  const msg = document.createElement("div");
  msg.className = `message ${className}`;
  msg.innerHTML = text;
  chatBody.appendChild(msg);
  chatBody.scrollTop = chatBody.scrollHeight;
}

function showTypingIndicator(){
  const typing = document.createElement("div");
  typing.className = "message bot-message typing-indicator";
  typing.id = "typingIndicator";
  typing.innerHTML = `<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>`;
  chatBody.appendChild(typing);
  chatBody.scrollTop = chatBody.scrollHeight;
}

function removeTypingIndicator(){
  const typing = document.getElementById("typingIndicator");
  if(typing) typing.remove();
}

async function sendMessage(){
  const msg = userInput.value.trim();
  if(!msg) return;
  addMessage(msg, "user-message");
  userInput.value = "";

  showTypingIndicator();

  try {
    const res = await fetch("gemini.php", {
      method: "POST",
      headers: {"Content-Type": "application/json"},
      body: JSON.stringify({message: msg})
    });
    const data = await res.json();
    removeTypingIndicator();

    if(data.candidates && data.candidates.length>0){
      addMessage(data.candidates[0].content.parts[0].text, "bot-message");
    } else {
      addMessage("Sorry, I couldn't understand.", "bot-message");
    }
  } catch(err){
    removeTypingIndicator();
    addMessage("Error connecting to assistant.", "bot-message");
    console.error(err);
  }
}

// ======= Mic Integration =======
// ======= Mic Integration =======
function startDictation(){
  if(!('webkitSpeechRecognition' in window)){
    alert("Your browser does not support voice typing");
    return;
  }

  const recognition = new webkitSpeechRecognition();
  recognition.lang = 'en-US'; // ya 'ur-PK' for Urdu
  recognition.interimResults = false; // final result pe trigger hoga
  recognition.maxAlternatives = 1;

  recognition.start();
recognition.onresult = function(event){
    let transcript = "";
    for(let i=0; i<event.results.length; i++){
        transcript += event.results[i][0].transcript;
    }

    // check if final
    if(event.results[0].isFinal){
        userInput.value = transcript;  // input me daal do
        sendMessage();                // aur automatically send kar do
    } else {
        userInput.value = transcript;  // type ho raha interim results
    }
}


  recognition.onerror = function(event){
    console.error("Speech recognition error:", event.error);

    if(event.error === "network"){
        alert("Network issue: Please check your internet connection.");
    } else if(event.error === "aborted"){
        alert("Speech recognition aborted. Please allow microphone access and try again.");
    } else if(event.error === "not-allowed" || event.error === "service-not-allowed"){
        alert("Microphone access denied. Please allow microphone to use voice typing.");
    } else if(event.error === "no-speech"){
        console.log("No speech detected, try speaking again."); // silently ignore
    }
  }
}


</script>
