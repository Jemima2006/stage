ClassicEditor.create(document.querySelector("#ckeditor_en"), {
    toolbar: {
        items: [
            "heading",
            "|",
            "bold",
            "italic",
            "link",
            "bulletedList",
            "numberedList",
            "|",
            "blockQuote",
            "|",
            "undo",
            "redo",
            "|",
            "uploadImage",
           
        ]
    },
})
    .then(function (e) {
        e.ui.view.editable.element.style.height = "250px";

        var input = document.querySelectorAll(".isvalide");
        var pubcard = document.querySelector(
            ".ck.ck-reset.ck-editor.ck-rounded-corners"
        );

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });

        $(".pubsave").on("click", function (event) {
            event.preventDefault();

            let urlback = $("#pubform").attr("data-bklink");
            let tablchek = 0;
            let pub = e.getData();
            let url = $("#pubform").attr("data-link");
            let method = $("#pubform").attr("data-method");

            input.forEach((element) => {
                let elem = element.value.trim().length;

                if (elem > 2) {
                    element.style.border = "solid 1px green";

                    // check pubcard and css
                    if (pub.trim().length < 10) {
                        pubcard.style.border = "solid 1px red";
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        pubcard.style.border = "solid 1px green";
                    }
                } else {
                    element.style.border = "solid 1px red";

                    // check pubcard and css
                    if (pub.trim().length < 10) {
                        pubcard.style.border = "solid 1px red";
                    } else {
                        pubcard.style.border = "solid 1px green";
                    }
                    tablchek++;
                    event.preventDefault();
                    event.stopPropagation();
                }
            });

            if (tablchek == 0 && pub.length > 10) {

                let form = document.querySelector("#pubform");
                let formData = new FormData(form);
                formData.append('pub', pub);

                console.log(method);

                for (const value of formData.values()) {
                    console.log(value);
                }

                $.ajax({
                    url: url,
                    method: method,
                    dataType: "text",
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function (response) {
                        input.forEach((elemento) => {
                            elemento.style.border = "solid 1px #ced4da";
                        });

                        pubcard.style.border = "solid 1px #ced4da";
                        $("#pubform")[0].reset();
                        $("div.ck.ck-editor__main").text("");

                        var toastLiveSuccess =
                            document.querySelector("#borderedToast2");

                        new bootstrap.Toast(toastLiveSuccess).show();
                        document
                            .querySelectorAll(".bd-example .toast")
                            .forEach(function (t) {
                                new bootstrap.Toast(t, { autohide: !1 }).show();
                            });

                  
                        // setTimeout(() => {
                        //     location.replace(urlback);
                        // }, 2500);
                    },
                    error: function (error) {
                        // Some error in ajax call
                        console.log(error);
                     //   document.write(error);
                        var toastLiveSuccess =
                            document.querySelector("#borderedToast3");

                        new bootstrap.Toast(toastLiveSuccess).show();
                        document
                            .querySelectorAll(".bd-example .toast")
                            .forEach(function (t) {
                                new bootstrap.Toast(t, { autohide: !1 }).show();
                            });
                    },
                });
            }
        });
    })
    .catch(function (e) {
        console.error(e);
    });

// $(".test").on("click", () => {
//      let urlback = $("#pubform").attr("data-bklink");
//      console.log("je suis dedans");
//      var toastLiveSuccess = document.querySelector("#borderedToast2");
//      console.log("je suis au lancement du toast");
//      new bootstrap.Toast(toastLiveSuccess).show();
//      document.querySelectorAll(".bd-example .toast").forEach(function (t) {
//          new bootstrap.Toast(t, { autohide: !1 }).show();
//     });
//    console.log($('div.ck.ck-editor__main').text());

// });

