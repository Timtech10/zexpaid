function hideShowPass(e){
    var hideShowToggle = e.target.closest('div.hide-password-toggle');

    //get id
    var targetId = hideShowToggle.getAttribute('id');

    //get password input
    var targetInput = document.querySelector(`input#${targetId}`);
    //get input type
    var inputType = targetInput.getAttribute('type');

    //hide-show logic
    if(inputType == 'password'){
        targetInput.setAttribute('type','text');
        hideShowToggle.innerHTML = '<span class="fas fa-lock-open"></span>';
    }else{
        targetInput.setAttribute('type','password');
        hideShowToggle.innerHTML = '<span class="fas fa-lock"></span>';
    }
}