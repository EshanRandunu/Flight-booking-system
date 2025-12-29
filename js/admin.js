function showSlide1(slideNumber) {
    document.getElementById("text-1").style.display = "none";
    document.getElementById("text-2").style.display = "none";
    
    document.getElementById("dot1").classList.remove("active");
    document.getElementById("dot2").classList.remove("active");

    if (slideNumber === 1) {
        document.getElementById("text-1").style.display = "block";
        document.getElementById("dot1").classList.add("active");
    } else if (slideNumber === 2) {
        document.getElementById("text-2").style.display = "block";
        document.getElementById("dot2").classList.add("active");
    }
}
function showSlide2(slideNumber) {
    document.getElementById("text-3").style.display = "none";
    document.getElementById("text-4").style.display = "none";
    
    document.getElementById("dot3").classList.remove("active");
    document.getElementById("dot4").classList.remove("active");

    if (slideNumber === 3) {
        document.getElementById("text-3").style.display = "block";
        document.getElementById("dot3").classList.add("active");
    }else if (slideNumber === 4) {
        document.getElementById("text-4").style.display = "block";
        document.getElementById("dot4").classList.add("active");
    }
}

function showSlide3(slideNumber) {
    document.getElementById("text-5").style.display = "none";
    document.getElementById("text-6").style.display = "none";
    
    document.getElementById("dot5").classList.remove("active");
    document.getElementById("dot6").classList.remove("active");

    if (slideNumber === 5) {
        document.getElementById("text-5").style.display = "block";
        document.getElementById("dot5").classList.add("active");
    }else if (slideNumber === 6) {
        document.getElementById("text-6").style.display = "block";
        document.getElementById("dot6").classList.add("active");
    }
}

function initializePage() {
    showSlide1(1); 
    showSlide2(3); 
    showSlide3(5);
}

window.onload = initializePage;