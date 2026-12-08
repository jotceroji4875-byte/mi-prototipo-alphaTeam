* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #063d2b, #15976a);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.login-container {
    background: white;
    width: 100%;
    max-width: 430px;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.25);
}

.logo {
    text-align: center;
    margin-bottom: 30px;
}

.logo-icon {
    background: #12845c;
    color: white;
    width: 65px;
    height: 65px;
    margin: auto;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: bold;
}

.logo h1 {
    color: #12845c;
    margin-top: 12px;
    font-size: 32px;
}

.logo p {
    color: #777;
    font-size: 12px;
    margin-top: 8px;
}

form h2 {
    color: #174b37;
    margin-bottom: 8px;
}

.subtitulo {
    color: #888;
    margin-bottom: 25px;
    font-size: 14px;
}

label {
    display: block;
    color: #285b45;
    font-weight: bold;
    margin: 15px 0 8px;
}

input {
    width: 100%;
    padding: 14px;
    border: 1px solid #d6e5dc;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

input:focus {
    border-color: #15976a;
    box-shadow: 0 0 0 3px #15976a20;
}

button {
    width: 100%;
    background: #12845c;
    color: white;
    border: none;
    padding: 15px;
    margin-top: 25px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #086b49;
}

.error {
    background: #ffe5e5;
    color: #b42318;
    padding: 12px;
    border-radius: 7px;
    font-size: 13px;
}

footer {
    text-align: center;
    color: #999;
    font-size: 11px;
    margin-top: 30px;
}