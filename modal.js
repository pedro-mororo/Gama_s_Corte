const modal = document.getElementById("modal");
modal.style.display = "none";
var ativo = false;

function ativarModal(){
    if(ativo){
        modal.style.display = "none";
        ativo = false;
    }
    else{
        modal.style.display = "block";
        ativo = true;
    }
}