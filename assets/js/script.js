document.addEventListener("DOMContentLoaded",function(){

const menuToggle=document.getElementById("menuToggle");
const navbar=document.getElementById("navbar");

if(menuToggle && navbar){

menuToggle.addEventListener("click",function(){

navbar.classList.toggle("active");

});

}



const searchForm=document.querySelector(".search-form");

if(searchForm){

searchForm.addEventListener("submit",function(e){

const input=this.querySelector("input[name='search']");

if(input.value.trim()==""){

e.preventDefault();

input.focus();

}

});

}



const quantityInputs=document.querySelectorAll("input[type='number']");

quantityInputs.forEach(function(input){

input.addEventListener("change",function(){

if(this.value<1){

this.value=1;

}

});

});



const alerts=document.querySelectorAll(".alert");

alerts.forEach(function(alert){

setTimeout(function(){

alert.style.display="none";

},4000);

});



const buttons=document.querySelectorAll(".btn");

buttons.forEach(function(btn){

btn.addEventListener("click",function(){

this.classList.add("clicked");

setTimeout(()=>{

this.classList.remove("clicked");

},300);

});

});



const cards=document.querySelectorAll(".product-card");

cards.forEach(function(card){

card.addEventListener("mouseenter",function(){

this.classList.add("hover");

});

card.addEventListener("mouseleave",function(){

this.classList.remove("hover");

});

});



const aiButton=document.getElementById("aiButton");
const aiBox=document.getElementById("aiBox");
const openAI=document.getElementById("openAI");

const openAIFeature=document.getElementById("openAIFeature");

if(openAIFeature){

openAIFeature.addEventListener("click",function(e){

e.preventDefault();

if(aiBox){

aiBox.classList.add("active");

}

});

}

if(aiButton){

aiButton.addEventListener("click",function(){

aiBox.classList.toggle("active");

});

}

if(openAI){

openAI.addEventListener("click",function(e){

e.preventDefault();

aiBox.classList.add("active");

});

}

});

const sendAI=document.getElementById("sendAI");
const aiMessage=document.getElementById("aiMessage");
const aiMessages=document.getElementById("aiMessages");

function appendMessage(text,type){

if(!aiMessages) return;

const div=document.createElement("div");

div.className="ai-message";

if(type==="user"){

div.innerHTML="<strong>You:</strong> "+text;

}else{

div.innerHTML="<strong>AI:</strong> "+text;

}

aiMessages.appendChild(div);

aiMessages.scrollTop=aiMessages.scrollHeight;

}

if(sendAI){

sendAI.addEventListener("click",sendMessage);

}

if(aiMessage){

aiMessage.addEventListener("keypress",function(e){

if(e.key==="Enter"){

e.preventDefault();

sendMessage();

}

});

}

function sendMessage(){

if(!aiMessage) return;

let message=aiMessage.value.trim();

if(message===""){

return;

}

appendMessage(message,"user");

aiMessage.value="";

appendMessage("Typing...","ai");

fetch("ai/ai_assistant.php",{

method:"POST",

headers:{

"Content-Type":"application/x-www-form-urlencoded"

},

body:"message="+encodeURIComponent(message)

})

.then(response=>response.json())

.then(data=>{

const msgs=document.querySelectorAll(".ai-message");

msgs[msgs.length-1].innerHTML="<strong>AI:</strong> "+data.reply;

aiMessages.scrollTop=aiMessages.scrollHeight;

})

.catch(function(){

const msgs=document.querySelectorAll(".ai-message");

msgs[msgs.length-1].innerHTML="<strong>AI:</strong> Unable to connect. Please try again.";

});

}

window.addEventListener("load", function () {

    const params = new URLSearchParams(window.location.search);

    if (params.has("search")) {

        const result = document.getElementById("searchResult");

        if (result) {

            result.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });

        }

    }

});