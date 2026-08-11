var exampleModal = document.getElementsByClassName("modal");

var showModal = document.getElementsByClassName("showmodal");

if ($(".modal").length !== 0) {

    exampleModal.forEach((element) => {

        element.addEventListener("show.bs.modal", function (e) {
            var t = e.relatedTarget.getAttribute("data-bs-whatever"),
                l = e.relatedTarget.getAttribute("data-bs-libcat"),
                li = e.relatedTarget.getAttribute("data-bs-link"), //link actualite
                des = e.relatedTarget.getAttribute("data-bs-descr");
                nam = e.relatedTarget.getAttribute("data-bs-nam");
                prenam = e.relatedTarget.getAttribute("data-bs-prenam");
                rank = e.relatedTarget.getAttribute("data-bs-rank");
                poste = e.relatedTarget.getAttribute("data-bs-poste");
                tof = e.relatedTarget.getAttribute("data-bs-tof");

            a = element.querySelector(".modal-title");

            if (des !== null) {
                console.log(li);
                if (li !== null) {
                    t = e.relatedTarget.getAttribute("data-bs-libcat");
                    (cod = element.querySelector(".modal-body #code")),
                        (lib = element.querySelector(".modal-body #libe"));
                    link = element.querySelector(".modal-body #link");
                } else {
                    // profil
                    if (nam !== null) {
                        t = e.relatedTarget.getAttribute("data-bs-nam");
                        (nom = element.querySelector(".modal-body .nom")),
                        (prnom = element.querySelector(".modal-body .prenoms")),
                        (hiera = element.querySelector(".modal-body #libe")),
                        (post = element.querySelector(".modal-body #post")),
                        (descrip = element.querySelector(".modal-body .description"));

                    } else{
                        (cod = element.querySelector(".modal-body #code")),
                        (lib = element.querySelector(".modal-body #libe"));
                    }
                   
                }

                a.textContent = "Profil de " + t;
                if (li !== null) {
                    (lib.value = l), (link.value = li);
                } else {
                 
                    // pfofil
                    if (nam !== null) {
                        console.log('je suis icci');
                        (nom.innerHTML = nam),
                        (descrip.innerHTML = des);
                        (prnom.innerHTML =  prenam);
                        (hiera.value = rank );
                        (post.value = poste); 
                    }else{
                        (lib.value = l), (cod.value = t);
                    }
                   
                }

            } else {
                if (li !== null) {
                    t = e.relatedTarget.getAttribute("data-bs-libcat");
                    (cod = element.querySelector(".modal-body #code")),
                        (lib = element.querySelector(".modal-body #libe"));
                    link = element.querySelector(".modal-body #link");
                } else {
                    (cod = element.querySelector(".modal-body #code")),
                        (lib = element.querySelector(".modal-body #libe"));
                }

                a.textContent = "Modification de " + t;
                if (li !== null) {
                    (lib.value = l), (link.value = li);
                } else {
                    (lib.value = l), (cod.value = t);
                }
            }
        });
    });
}
