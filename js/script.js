
// ---------------- ADD NEW FIELDS ---------
alert("JS CONNECTED");
function addNewWEfield() {
    let newNode = document.createElement("textarea");
    newNode.classList.add("form-control", "weField", "mt-3");
    newNode.setAttribute("rows", 3);
    newNode.setAttribute("placeholder", "Enter here");

    document.getElementById("we").insertBefore(newNode, document.getElementById("weaddButton"));
}

function addNewEQfield() {
    let newNode = document.createElement("textarea");
    newNode.classList.add("form-control", "eqfield", "mt-3");
    newNode.setAttribute("rows", 3);
    newNode.setAttribute("placeholder", "Enter here");

    document.getElementById("eq").insertBefore(newNode, document.getElementById("eqaddButton"));
}

function addNewSfield() {
    let newNode = document.createElement("textarea");
    newNode.classList.add("form-control", "sField", "mt-3");
    newNode.setAttribute("rows", 3);
    newNode.setAttribute("placeholder", "Enter here");

    document.getElementById("sF").insertBefore(newNode, document.getElementById("sAddButton"));
}


// ---------------- GENERATE CV ----------------

function generateCV(e) {
        if(e) e.preventDefault();

    console.log("Working click...");
    console.log("CV generating...");

    document.getElementById("nameT1").innerHTML = document.getElementById("nameField").value;
    document.getElementById("nameT2").innerHTML = document.getElementById("nameField").value;

    document.getElementById("contactT").innerHTML = document.getElementById("contactField").value;
    document.getElementById("addressT").innerHTML = document.getElementById("addressField").value;

    document.getElementById("emailT").innerHTML = document.getElementById("emailField").value;
    document.getElementById("instaT").innerHTML = document.getElementById("instaField").value;
    document.getElementById("linkedT").innerHTML = document.getElementById("linkedField").value;

    document.getElementById("objectiveT").innerHTML = document.getElementById("objectiveField").value;

    let skills = document.getElementsByClassName("sField");
    let str = "";
    for (let e of skills) {
        if (e.value.trim() !== "") {
            str += `<li>${e.value}</li>`;
        }
    }
    document.getElementById("sT").innerHTML = str;

    let wes = document.getElementsByClassName("weField");
    let str1 = "";
    for (let e of wes) {
        if (e.value.trim() !== "") {
            str1 += `<li>${e.value}</li>`;
        }
    }
    document.getElementById("weT").innerHTML = str1;

    let eqs = document.getElementsByClassName("eqfield");
    let str2 = "";
    for (let e of eqs) {
        if (e.value.trim() !== "") {
            str2 += `<li>${e.value}</li>`;
        }
    }
    document.getElementById("eqT").innerHTML = str2;

    let file = document.getElementById("imageField").files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function () {
            document.getElementById("imgT").src = reader.result;
        };
        reader.readAsDataURL(file);
    }

    document.getElementById("cv-form").style.display = "none";
    document.getElementById("cv-template").style.display = "block";

    window.scrollTo(0, document.body.scrollHeight);
}
// ---------------- IMAGE PREVIEW ----------------

function previewFile() {
    let preview = document.getElementById("img8");
    let file = document.getElementById("imageField").files[0];

    if (file) {
        let reader = new FileReader();

        reader.onload = function () {
            preview.src = reader.result;
        };

        reader.readAsDataURL(file);
    }
}


// ---------------- PRINT CV ----------------

function printCV() {
    window.print();
}