



$(document).ready(() => {
    //console.log("je suis dans ton script");
    if ($("#phone").length !== 0) {
        formregister();
    }

    if ($("#Modalmodif").length !== 0) {
        loadmodal();
        console.log("on est dedans");
    }

});

// validation for phone number for registation
function formregister() {
    var reset = function () {
        input.classList.remove("error");
        errorMsg.innerHTML = "";
        errorMsg.classList.add("d-none");
    };

    // on blur: validate for phone number
    input.addEventListener("blur", function () {
        reset();
        if (input.value.trim()) {
            if (iti.isValidNumber()) {
                $("#phone").css("border", "2px green solid ");
                var errorCode = iti.isValidNumber();
            } else {
                input.classList.add("error");
                var errorCode = iti.getValidationError();
                errorMsg.innerHTML = errorMap[errorCode];
                $("#phone").css("border", "2px red solid ");
                errorMsg.classList.remove("d-none");
            }
            var number = iti.getNumber();

            $("#phone").val(number);
        }
    });

    // on keyup / change flag: reset
    input.addEventListener("change", reset);
    input.addEventListener("keyup", reset);

    // event before send  formulaire
    $("form").submit(function (event) {
        if (iti.isValidNumber() === true) {
            return;
        }

        $("#error-msg").text("Numero pas valide").show().fadeOut(2500);
        event.preventDefault();
    });

    /*
     *modal script
     */
}

function loadmodal() {
    var myModal = document.getElementById("Modalmodif");
    var myInput = document.getElementById("myInput");

    console.log("dans le le looad model");
    myModal.addEventListener("shown.bs.modal", function (e) {
        var codCat = e.relatedTarget.getAttribute("data-bs-whatever");
        //myInput.focus()
        console.log(codCat);
    });
}

// formulaire send bouton 

$("#sendbtn").on("click", function (event) {
   // console.log(event);
    var input = document.querySelectorAll(".isvalide");

    var select = document.querySelectorAll(".myselect");

    var select2 = document.querySelectorAll(".select2-multiple");

    var num_valide = document.querySelectorAll(".isnumber");

    // console.log(input);
    input.forEach((element) => {
        // console.log(element.value);
        let elem = element.value.trim().length;
        if (elem > 2) {
            // alert('Veuillez bien renseigner les champs');
            element.style.border = "solid 1px green";
        } else {
            element.style.border = "solid 1px red";

            event.preventDefault();
            event.stopPropagation();
            // console.log(event );
        }
        //console.log(elem);
    });

    select.forEach((selectelmt) => {
        // console.log(element.value);
        let elem3 = selectelmt.value.trim().length;
        if (elem3 > 2) {
            // alert('Veuillez bien renseigner les champs');
            selectelmt.style.border = "solid 1px green";
        } else {
            selectelmt.style.border = "solid 1px red";

            event.preventDefault();
            event.stopPropagation();
            // console.log(event );
        }
        console.log(elem3);
    });

    select2.forEach((select2elmt) => {
        // console.log(element.value);
        let elem4 = select2elmt.value.length;

        if (elem4 > 2) {
            // alert('Veuillez bien renseigner les champs');
            select2elmt.style.border = "solid 1px green !important";
        } else {
            select2elmt.style.border = "solid 1px red !important";
            event.preventDefault();
            event.stopPropagation();
            // console.log(event );
        }
        //  console.log(elem4);
    });

    num_valide.forEach((numelem) => {
        let number = numelem.value;
        if (number > 0) {
            numelem.style.border = "solid 1px green";
        } else {
            numelem.style.border = "solid 1px red";

            event.preventDefault();
            event.stopPropagation();
            // console.log(event );
        }
    });
});




