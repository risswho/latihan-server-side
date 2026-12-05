@include('layout.layout')

<div class="container">
    <div class="flex justify-center h-screen items-center">
        <div>
            <div>
                <label for="">name</label>
            </div>
            <div>
                <input type="text" name="name" id="name" class="border">
            </div>

            @error('name')
                <p>{{ $message }}</p>
            @enderror

            <div>
                <div>
                    <label for="">slug</label>
                </div>

                <div>
                    <input type="text" name="slug" id="slug" class="border">
                </div>

                @error('slug')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div>
                    <label for="">deskripsi</label>
                </div>

                <div>
                    <input type="text" name="description" id="description" class="border">
                </div>
            </div>

            <button onclick= "handleCreate()" type="submit" class="border">tambah data</button>
        </div>
    </div>
</div>

<script>
    function handleCreate(){
        const name = document.getElementById("name").value
        const slug = document.getElementById("slug").value
        const description = document.getElementById("description").value

        console.log(name, slug, description)

        fetch('/api/course/create', {
            method: "post",
            headers: {
                "Content-type" : "application/json",
                "Accept" : "application/json",
                "Authorization" : "Bearer " + localStorage.getItem("token")
            },

            body: JSON.stringify({name, slug, description})
        })
        .then((res) => res.json())
        .then((res) => {
            window.location.replace('/dashboard')
            console.log(res)
        })
    }
</script>