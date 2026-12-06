@include('layout.layout')

<div class="container">
    <div class="flex justify-center items-center">
        <h1>edit</h1>
    </div>
    <div class="flex justify-center min-h-screen items-center">

        <div>
            <div>
                <label for="">name</label>
            </div>

            <div>
                <input type="text" name="name" id="name" class="border">
            </div>

            <div>
                <div>
                    <label for="">slug</label>
                </div>

                <div>
                    <input type="text" name="slug" id="slug" class="border">
                </div>
            </div>

            <div>
                <div>
                    <label for="">description</label>
                </div>

                <div>
                    <input type="text" name="description" id="description" class="border">
                </div>
            </div>

            <button onclick="handleEdit()" type="submit" class="border">edit</button>
        </div>        
    </div>
</div>

<script>
    function handleEdit(){
        const name = document.getElementById("name").value
        const slug = document.getElementById("slug").value
        const description = document.getElementById("description").value

        console.log(name, slug, description)

        fetch('/course/edit/{id}' {
            method : "put",
            headers: {
            "Content-type" : "Apllication/json",
            "Accept" : "Application/json",
            "Authorization" : "Bearer " + localStorage.getItem(token)
            },
            body : JSON.stringify{{ name, slug, description }}
        })
        .then((res) => res.json())
        .then((res) => {
            // window.location.replace()
            console.log(res)
        })
    }
</script>