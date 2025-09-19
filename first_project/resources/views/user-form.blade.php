<div>
    <form action="adduser" method="post">
            @csrf
            <h2>Add New User</h2>
            <input type="text" placeholder="Enter user name" name="username">
            <input type="email" placeholder="Enter your email" name="email">
            <div>
                <h4 style="display:inline">User Skill : </h4>
                <label for="php">PHP</label>
                <input type="checkbox" name="skill[]" value="PHP" id="php">
                <label for="java">Java</label>
                <input type="checkbox" name="skill[]" value="JAVA" id="java">
                <label for="node">Node</label>
                <input type="checkbox" name="skill[]" value="NODE" id="node">
            </div>
            <div>
                <h4 style="display:inline">Gender : </h4>
                <label for="male">Male</label>
                <input type="radio" name="gender" id="male" value="male">
                <label for="female">Female</label>
                <input type="radio" name="gender" id="female" value="female">
                <label for="other">Other</label>
                <input type="radio" name="gender" id="ohter" value="other">
            </div>
            <div>
                <h4 style="display:inline">City : </h4>
                <select name="city" id="">
                    <option value="Nagpur">Nagpur</option>
                    <option value="Pune">Pune</option>
                    <option value="Hyderabad">Hyderabad</option>
                    <option value="Bangalore">Bangalore</option>
                </select>
            </div>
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
        color:blue;
    }
    form {
        border:2px solid blue;
        display:flex;
        flex-direction:column;
        padding:20px;
        width: 500px;
        /* height: 350px; */
        border-radius:5px;
    }

    input, button {
        margin:10px;
        padding:8px;
    }

    div {
        margin:5px;
    }

    button {
        background-color:#2196F3;
        color:blue;
        border:1px solid #2196F3;
        border-radius:5px;
    }
</style>