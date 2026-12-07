// =========================================
// ISTE 240 - Exercise 03
// JavaScript
// =========================================


// ---------- Mobile Menu ----------

const menuButton = document.querySelector(".menu-button");
const menuList = document.querySelector(".menu-list");

menuButton.addEventListener("click", function () {

    menuList.classList.toggle("show");

});


// ---------- Form Validation ----------

function validateForm() {

    const visitor = document.getElementById("visitor-name").value.trim();

    const visitDate = document.getElementById("visit-date").value;


    // Check visitor name

    if (visitor === "") {

        alert("Please enter your name.");

        document.getElementById("visitor-name").focus();

        return false;
    }


    // Check visit date

    if (visitDate === "") {

        alert("Please enter the date you visited Queens.");

        document.getElementById("visit-date").focus();

        return false;
    }


    // Get today's date

    const today = new Date();

    today.setHours(0, 0, 0, 0);


    // Convert selected date

    const selectedDate = new Date(visitDate + "T00:00:00");


    // Date must be in the past

    if (selectedDate >= today) {

        alert("The visit date must be in the past. Please select an earlier date.");

        document.getElementById("visit-date").focus();

        return false;
    }


    // Form can be submitted

    return true;
}