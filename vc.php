<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor</title>
    <link rel="icon" type="image/x-icon" href="./favicon.ico">
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            border-radius:10px;
            background: linear-gradient(rgb(228, 248, 252),rgb(238, 16, 127));
            height:100vh;
        }
        img{
            margin-top:3%;
            width: 520px;
            height: 440px;
            border:1px solid #fff;
            border-radius:10px;
            margin-left:20px;
        }
        #hs{
            float:right;
            top:10%;
            margin-top:20px;
        }
        #hs h1{
            text-align: center;
            color:rgb(230, 6, 92);
            margin-right:60px;
            font-family: 'Courier New', Courier, monospace;
        }
        #hs p{
            margin-top:15px;
            margin-right:50px;
            color:black;
            font-family: 'Courier New', Courier, monospace;
        }@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Inter", sans-serif;
}

.hell {
    margin-top: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

h1 {
    color: #17089c;
    font-size: 2rem;
    font-weight: 600;
}

h1 span {
    color:#f32170;
    position: relative;
}

h1 span::before {
    content: "";
    height: 30px;
    width: 2px;
    position: absolute;
    top: 50%;
    right: -8px;
    background: green;
    transform: translateY(-45%);
    animation: blink 0.7s infinite;
}

h1 span.stop-blinking::before {
    animation: none;
}

@keyframes blink {
    50% { opacity: 0 }
}
    </style>
</head>
<body>
    <div class="hell">
    <h1>Editor <span></span></h1>
    </div>
    <div id="hs">
        <h1>Form Editor's Desk</h1>
        <p>Name: Varun Chalke</p>
        <p>Occupation: Editor</p>
        <p>Experience: Industrial- 20 years</p>
        <p style="margin-top:50px;"><p>A person who reviews and edits the code written by web developers.</p><p> A website coding editor can help improve the quality, readability,</p><p> and functionality of the website code. A website coding editor can also</p><p> provide feedback, suggestions, and best practices to the web developers.</p>
    </div>
    <img src="editor.jpg">
    <script>
        const dynamicText= document.querySelector("h1 span");
const words = ["A good editor doesn't rewrite words, he or she rewires synapses.", "The first draft is black and white. Editing gives the story color.","So the writer who breeds more words than he needs,chore for reader who reads."];
let wordIndex = 0;
let charIndex =0;
let isDeleting = false;
const typeEffect =() =>{
    const currentWord = words[wordIndex];
    const currentChar = currentWord.substring(0,charIndex);
    dynamicText.textContent = currentChar;
    dynamicText.classList.add("stop-blinking");
    if(!isDeleting && charIndex < currentWord.length){
        charIndex++;
        setTimeout(typeEffect,100);
    }
    else if (isDeleting && charIndex > 0){
        charIndex--;
        setTimeout(typeEffect,100);
    }else{
        isDeleting = !isDeleting;
        dynamicText.classList.remove("stop-blinking");
        wordIndex = !isDeleting ? (wordIndex + 1) % words.length : wordIndex;
        setTimeout(typeEffect,50);
    }
}
typeEffect();
    </script>
</body>
</html>