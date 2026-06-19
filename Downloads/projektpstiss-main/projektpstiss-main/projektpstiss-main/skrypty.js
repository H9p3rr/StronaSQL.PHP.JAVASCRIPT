var WindowWidth = window.innerWidth;

console.log(WindowWidth);
  
if (WindowWidth < 550) {
    function openNav() {
        document.getElementById("mySidenav").style.width = "100%";
    }
}
else {
    function openNav() {
        document.getElementById("mySidenav").style.width = "250px";
    }
}

/* Set the width of the side navigation to 0 */
function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
}