// Demo auth page shared JS (attach to window for inline handlers)
(function(){
    window.validateLoginForm = function(event){
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        if (!email || !password || !email.value || !password.value) {
            event.preventDefault();
        }
    };

    window.validateSignupForm = function(event){
        const name = document.getElementById('name');
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        const confirm = document.getElementById('confirm');
        if (!name || !email || !password || !confirm ||
            !name.value || !email.value || !password.value || password.value !== confirm.value) {
            event.preventDefault();
        }
    };
})();


