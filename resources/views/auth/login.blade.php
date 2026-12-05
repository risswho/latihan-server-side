@include('layout.layout')

<div class="container">
    <div class="flex justify-center h-screen items-center">
        <div>
            <div>
                <label for="">username</label>
            </div>
            <div>
                <input type="text" name="username" id="username" class="border">
            </div>

            <div>
                <div>
                    <label for="">password</label>
                </div>

                <div>
                    <input type="password" name="password" id="password" class="border">
                </div>
            </div>

            <div>
                <button type="submit" class="border" onclick="handleLogin()">login</button>
            </div>
        </div>

        <div>
            <p>belum punya akun? <a href="/register">buat akun</a></p>
        </div>
    </div>
</div>

<script>
    function handleLogin(){
        const username = document.getElementById("username").value
        const password = document.getElementById("password").value

        console.log(username, password)

        fetch('/api/login',{
            method: "post",
            headers: {
                "Content-type" : "application/json"
            },

            body: JSON.stringify({username, password})
        })
        .then((res) => res.json())
        .then((res) => {
            // console.log(res)
            localStorage.setItem("token", res.user[1])
            window.location.replace('/dashboard')
        })
    }
</script>