window.onscroll = function() {myFunction()};

function myFunction() {
var scrollPosition = document.documentElement.scrollTop;
var gridContainer = document.getElementById("myDiv");

if (scrollPosition > 300) {
    gridContainer.style.gridTemplateColumns = "50px";
    document.getElementById("myDiv").classList.remove("nav-icon");
    document.getElementById("myDiv").classList.add("nav-container");
} else if (scrollPosition < 300 && gridContainer.style.gridTemplateColumns == "50px") {
    gridContainer.style.gridTemplateColumns = "auto auto auto auto auto auto auto auto auto auto auto auto";
    document.getElementById("myDiv").classList.remove("nav-container");
    document.getElementById("myDiv").classList.add("nav-icon");
}
}