@include('layout.layout')


    <div class="container">
        <div class="flex justify-center h-screen items-center">
            <div>
                <div>
                    <label for="">full name</label>
                </div>

                <div>
                    <input type="text" name="full_name" id="full_name" class="border">
                </div>
                
                <div>
                    <div>
                        <label for="">username</label>
                    </div>

                    <div>
                        <input type="text" name="username" id="username" class="border">
                    </div>
                </div>

                <div>
                    <div>
                        <label for="">password</label>
                    </div>

                    <div>
                        <input type="passsword" name="password" id="password" class="border">
                    </div>
                </div>

                <div>
                    <button onclick="handleRegister()" type="submit" class="border">register</button>
                </div>
            </div>
        </div>
    </div>

<script>
    function handleRegister() {
        const full_name = document.getElementById("full_name").value
        const username = document.getElementById("username").value
        const password = document.getElementById("password").value

        console.log(full_name, username, password)

        fetch('/api/register', {
            method: "post",
            headers: {
                "Content-type" : "application/json",
                "Accept" : "application/json"
            },

            body: JSON.stringify({full_name,username, password})
        })
        .then((res) => res.json())
        .then((res) => {
            localStorage.setItem("token", res.user[1])
            window.location.replace('/dashboard')
        })
    }
</script>