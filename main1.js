const tabs = document.querySelectorAll(".scrollable-tabs-container a");
const rightArrow = document.querySelector(
  ".scrollable-tabs-container .right-arrow svg"
);
const leftArrow = document.querySelector(
  ".scrollable-tabs-container .left-arrow svg"
);
const tabsList = document.querySelector(".scrollable-tabs-container ul");
const leftArrowContainer = document.querySelector(
  ".scrollable-tabs-container .left-arrow"
);
const rightArrowContainer = document.querySelector(
  ".scrollable-tabs-container .right-arrow"
);

const removeAllActiveClasses = () => {
  tabs.forEach((tab) => {
    tab.classList.remove("active");
  });
};

tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    removeAllActiveClasses();
    tab.classList.add("active");
  });
});

const manageIcons = () => {
  if (tabsList.scrollLeft >= 20) {
    leftArrowContainer.classList.add("active");
  } else {
    leftArrowContainer.classList.remove("active");
  }

  let maxScrollValue = tabsList.scrollWidth - tabsList.clientWidth - 20;
  console.log("scroll width: ", tabsList.scrollWidth);
  console.log("client width: ", tabsList.clientWidth);

  if (tabsList.scrollLeft >= maxScrollValue) {
    rightArrowContainer.classList.remove("active");
  } else {
    rightArrowContainer.classList.add("active");
  }
};

rightArrow.addEventListener("click", () => {
  tabsList.scrollLeft += 200;
  manageIcons();
});

leftArrow.addEventListener("click", () => {
  tabsList.scrollLeft -= 200;
  manageIcons();
});

tabsList.addEventListener("scroll", manageIcons);

let dragging = false;

const drag = (e) => {
  if (!dragging) return;
  tabsList.classList.add("dragging");
  tabsList.scrollLeft -= e.movementX;
};

tabsList.addEventListener("mousedown", () => {
  dragging = true;
});

tabsList.addEventListener("mousemove", drag);

document.addEventListener("mouseup", () => {
  dragging = false;
  tabsList.classList.remove("dragging");
});

function search() {
  window.scroll(0,2453);
let filter = document.getElementById('find').value.toUpperCase();
let item = document.querySelectorAll('.product');
let l = document.getElementsByTagName('h3');
for(var i = 0;i<=l.length;i++){
let a=item[i].getElementsByTagName('h3')[0];
let value=a.innerHTML || a.innerText || a.textContent;
if(value.toUpperCase().indexOf(filter) > -1) {
item[i].style.display="";
}
else
{
item[i].style.display="none";
}
}
}
var checkstatus = function(){
  if(navigator.onLine ==true){
    document.getElementById("net").innerHTML="Network Connected:<br>Get access to Payment Gateway";
  }else{
    document.getElementById("net").innerHTML=" 404 Error Found<br>Network Disconncted: Please check your internet is On<br>Else you won't be able access Payment Gateway";
  }
}
checkstatus();
window.addEventListener('online',function(){
  checkstatus();
});
checkstatus();
window.addEventListener('offline',function(){
  checkstatus();
});
var modal = document.getElementById('myModal');
var span = document.getElementsByClassName("close")[0];
span.onclick = function() {
modal.style.display = "none";
}
var modal2 = document.getElementById('myModal2');
window.onclick = function(event) {
if (event.target == modal2) {
  modal2.style.display = "none";
}
}
var span2 = document.getElementsByClassName("close2")[0];
span2.onclick = function() {
modal2.style.display = "none";
}

var modal3 = document.getElementById('myModal3');
var span3 = document.getElementsByClassName("close3")[0];
window.onmousemove = function(event) {
  if (event.target == modal3) {
    modal3.style.display = "none";
  }
  }
span3.onclick = function() {
modal3.style.display = "none";
}

var modal4 = document.getElementById('myModal4');
var span4 = document.getElementsByClassName("close4")[0];
span4.onclick = function() {
modal4.style.display = "none";
}
window.ondblclick = function(event) {
  if (event.target == modal4) {
    modal4.style.display = "none";
  }
  }
 