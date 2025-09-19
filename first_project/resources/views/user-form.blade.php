<div>
    <form action="adduser" method="post">
            @csrf
            <h2>Add New User</h2>
            <input type="text" placeholder="Enter user name" name="username">
            <input type="email" placeholder="Enter your email" name="email">
            <input type="text" placeholder="Enter your city" name="city">
            <button>Add New User</button>
    </form>
<!-- Do what you can, with what you have, where you are. - Theodore Roosevelt -->
</div>

<style>
    body {
        display:flex;
        align-items:center;
        justify-content:center;
    }
    h2 {
        text-align:center;
    }
    form {
        border:2px solid blue;
        display:flex;
        flex-direction:column;
        padding:20px;
        width: 500px;
        height: 350px;
        color:blue;
        border-radius:5px;
    }

    input, button {
        margin:10px;
        padding:10px;
    }

    button {
        background-color:#2196F3;
        color:blue;
        border:1px solid #2196F3;
        border-radius:5px;
    }
</style>