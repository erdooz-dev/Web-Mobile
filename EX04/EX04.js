
let lightState = false;

function toggleBulb()
{
    "use strict";

    const bulb = document.getElementById("bulbImage");
    const message = document.getElementById("message");

    if(lightState === false) {
        bulb.src = "images/lightbulb_on.png";
        bulb.alt = "Light bulb turned on";
        message.innerHTML = "Light is On. Please do not forget to turn off the lights when you leave the room.";
        lightState = true;
    }
    else {
        bulb.src = "images/lightbulb_off.png";
        bulb.alt = "Light bulb turned off";
        message.innerHTML = "Lights Out. Time to Sleep and Recharge for Tomorrow.";
        lightState = false;
    }
}

function clearWelcomeStudent() {
    "use strict";
    document.getElementById("fname").value = '';
    document.getElementById("major").value = '';
    document.getElementById("welcomeOutput").innerHTML = '';
    document.getElementById("fname").style.backgroundColor = '';
    document.getElementById("fname").style.border = '';
}

function welcomeStudent()
{
    "use strict";

    const fname = document.getElementById("fname").value.trim();
    const major = document.getElementById("major").value.trim();
    const output = document.getElementById("welcomeOutput");
    const firstNameBox = document.getElementById("fname");

    if(fname === '') {
        output.innerHTML = '';
        firstNameBox.style.backgroundColor = 'pink';
        firstNameBox.style.border = '2px solid red';
        return;
    }

    firstNameBox.style.backgroundColor = '';
    firstNameBox.style.border = '';

    const message = "Welcome " + fname + "! Your major is " + major + ".";
    output.innerHTML = message;
    alert(message);
    console.log(message);
}

function studyAdvisor()
{
    "use strict";

    const hours = Number(document.getElementById("studyHours").value);
    const output = document.getElementById("studyOutput");

    if(hours >= 0 && hours <= 4) {
        output.innerHTML = "You may need to dedicate more time to studying.";
    }
    else if(hours >= 5 && hours <= 10) {
        output.innerHTML = "Good start. Additional study time may improve performance.";
    }
    else if(hours >= 11 && hours <= 20) {
        output.innerHTML = "Excellent study habits. Keep up the great work.";
    }
    else if(hours >= 21) {
        output.innerHTML = "Outstanding dedication to your coursework.";
    }
    else {
        output.innerHTML = '';
    }
}

function themeSelector()
{
    "use strict";

    const selected = document.getElementById("themeColor").value;
    const output = document.getElementById("themeOutput");

    if(selected === "clear") {
        document.body.style.backgroundColor = '';
        output.innerHTML = "Selected Theme Color: CLEAR";
    }
    else {
        document.body.style.backgroundColor = selected;
        output.innerHTML = "Selected Theme Color: " + selected.toUpperCase();
    }
}

function clearGPARecognition(){
    "use strict";
    document.getElementById("gpa").value = '';
    document.getElementById("gpaOutput").innerHTML = '';
}

function gpaRecognition()
{
    "use strict";

    const gpa = Number(document.getElementById("gpa").value);
    const output = document.getElementById("gpaOutput");

    if(gpa >= 3.85 && gpa <= 4.0) {
        output.innerHTML = "Dean List";
    }
    else if(gpa >= 3.5 && gpa < 3.85) {
        output.innerHTML = "Strong Academic Standing";
    }
    else if(gpa >= 3.0 && gpa < 3.5) {
        output.innerHTML = "Good Academic Progress";
    }
    else if(gpa >= 0 && gpa < 3.0) {
        output.innerHTML = "Improvement Recommended";
    }
    else {
        output.innerHTML = '';
    }
}

function clearTuitionCosts(){
    "use strict";
    document.getElementById("credits").value = '';
    document.getElementById("cost").value = '';
    document.getElementById("tuitionOutput").innerHTML ='';
}

function tuitionEstimator()
{
    "use strict";

    const credits = Number(document.getElementById("credits").value);
    const cost = Number(document.getElementById("cost").value);
    const tuition = credits * cost;
    const output = document.getElementById("tuitionOutput");

    output.innerHTML = "Tuition is $" + tuition.toFixed(2);
    console.log("Tuition is $" + tuition.toFixed(2));
}

function toggleMenu()
{
    "use strict";

    const menu = document.getElementById("menuLinks");
    menu.classList.toggle("showMenu");
}
