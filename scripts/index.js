    const loginShow = document.querySelector('#show-login');
    const signupShow = document.querySelector('#show-signup');

    const loginForm = document.querySelector('.login');
    const signupForm = document.querySelector('.signup');

    loginShow.addEventListener('click', (e)=>{
        loginForm.style.display = "block";
        signupForm.style.display = "none";
    });

      signupShow.addEventListener('click', (e)=>{
        loginForm.style.display = "none";
        signupForm.style.display = "block";
    });