
var WindowWidth = window.innerWidth;

console.log(WindowWidth);
  
// Sprawdza szerokosc strony i bazujac na niej otwiera menu boczne na calej stronie lub tylko na 250px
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

/* Zamyka menu boczne */
function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
}

function pokazDaneDlaInstruktora() {
    var checkBoxInst = document.getElementById("checkinst");

    var daneInstruktora = document.getElementById("daneInstruktora");

    if (checkBoxInst.checked == true){
        daneInstruktora.style.display = "flex";
        document.getElementById("textinst1").required = true;
        document.getElementById("textinst2").required = true;
        document.getElementById("textinst3").required = true;
    } else {
        daneInstruktora.style.display = "none";
        document.getElementById("textinst1").required = false;
        document.getElementById("textinst2").required = false;
        document.getElementById("textinst3").required = false;
    }
}

function pokazDaneDlaWlasciciela() {
    var checkBoxWlas = document.getElementById("checkwlas");

    var daneWlasciciela = document.getElementById("daneWlasciciela");

    if (checkBoxWlas.checked == true){
        daneWlasciciela.style.display= "flex";
        document.getElementById("textwlas1").required = true;
        document.getElementById("textwlas2").required = true;
        document.getElementById("textwlas3").required = true;
        document.getElementById("textwlas4").required = true;
        document.getElementById("textwlas5").required = true;
        document.getElementById("textwlas6").required = true;
        document.getElementById("textwlas8").required = true;
        document.getElementById("textwlas9").required = true;
        document.getElementById("textwlas10").required = true;
        document.getElementById("textwlas11").required = true;
    } else {
        daneWlasciciela.style.display = "none";
        document.getElementById("textwlas1").required = false;
        document.getElementById("textwlas2").required = false;
        document.getElementById("textwlas3").required = false;
        document.getElementById("textwlas4").required = false;
        document.getElementById("textwlas5").required = false;
        document.getElementById("textwlas6").required = false;
        document.getElementById("textwlas8").required = false;
        document.getElementById("textwlas9").required = false;
        document.getElementById("textwlas10").required = false;
        document.getElementById("textwlas11").required = false;
    }
}

function pokazDaneDlaSedzi() {
    var checkBoxSedz = document.getElementById("checksedz");

    var daneSedzi = document.getElementById("daneSedzi");

    if (checkBoxSedz.checked == true){
        daneSedzi.style.display= "flex";
        document.getElementById("textsedz1").required = true;
        document.getElementById("textsedz2").required = true;
        document.getElementById("textsedz3").required = true;
    } else {
        daneSedzi.style.display = "none";
        document.getElementById("textsedz1").required = false;
        document.getElementById("textsedz2").required = false;
        document.getElementById("textsedz3").required = false;
    }
}