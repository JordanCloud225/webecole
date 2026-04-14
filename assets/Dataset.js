function verifyDatas(url, data){
    jQuery.ajax({
        type: "POST",
        url: url,
        cache: false,
        data:  {'mat': data },
        success: function (reponse) {
            if (reponse.code === 3) {
                $("#loader").hide();
                alert(reponse.message);

            }else if(reponse.code === 2){
                nom = reponse.nom;
                prenom = reponse.prenom;
                $('#inscriptionformation_nometud').val(nom)
                $('#inscriptionformation_prenometud').val(prenom)
            }else if (reponse.code === 1) {
                $("#loader").hide();
                alert(reponse.message);
            }

        },
        error: function (err) {
            $("#loader").hide();
        },
        beforeSend: function () {
            $("#loader").show();
        },
        complete: function () {
            $("#loader").hide();
        }
})
}

function verifyData(url, data){
        jQuery.ajax({
            type: "POST",
            url: url,
            cache: false,
            data:  {'mat': data },
            success: function (reponse) {
                if (reponse.code === 3) {
                    $("#loader").hide();
                    alert(reponse.message);

                }else if(reponse.code === 1){
                    nom = reponse.nom;
                    prenom = reponse.prenom;
                    mtanterieur = reponse.montanterieur;
                    $('#inscription_soldeant').val(mtanterieur)
                    $('#inscription_nometud').val(nom)
                    $('#inscription_prenometud').val(prenom)
                }

            },
            error: function (err) {
                $("#loader").hide();
            },
            beforeSend: function () {
                $("#loader").show();
            },
            complete: function () {
                $("#loader").hide();
            }
    })
}

function paiementData(url, matricule, annee ){

    jQuery.ajax({
        type: "POST",
        url: url,
        cache: false,
        data:  {'matricule': matricule, 'anneescolaire': annee },
        success: function (reponse) {
            if (reponse.code === 3) {
                $("#loader").hide();
                alert(reponse.message);

            }else if(reponse.code === 1){
                let nomprenom = reponse.nom+' '+reponse.prenom ;
                $('#paiement_codclass').val(reponse.classe)
                $('#paiement_montant').val(reponse.montant)
                $('#paiement_solde').val(reponse.solde)
                $('#paiement_totalpaye').val(reponse.totalpaye)
                $('#paiement_totalscolarite').val(reponse.montantantscol)
                $('#paiement_totalpayemt').val(reponse.montantantpaye)
                $('#paiement_restepaye').val(reponse.montantantreste)
                $('#paiement_identetud').val(nomprenom)
            }

        },
        error: function (err) {
            $("#loader").hide();

        },
        beforeSend: function () {
            $("#loader").show();
        },
        complete: function () {
            $("#loader").hide();
        }

    })
}