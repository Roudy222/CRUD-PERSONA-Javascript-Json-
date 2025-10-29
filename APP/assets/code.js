const app = new (function (){

    this.tbody = document.getElementById("tbody");
    this.id = document.getElementById("id");
    this.nombres = document.getElementById("nombres");
    this.email = document.getElementById("email");
    this.edad = document.getElementById("edad");
    //obtener los datos
    this.listado = () => {
        fetch("../controllers/listado.php")
        .then((res)=>res.json())
        .then((data)=>{
            //console.log(data)// ✅ Aquí deberías ver el array en consola
            this.tbody.innerHTML =""; // si la tbody es vacio 
            data.forEach(item => {
                this.tbody.innerHTML +=`
                <tr>
                <td>${item.id}</td>
                <td>${item.nombres}</td>
                <td>${item.email}</td>
                <td>${item.edad}</td>
                <td>
                <a href ="javascript::" class="btn btn-info btn-sm" onclick="app.editar(${item.id})">Editar</a>
                <a href ="javascript::" class="btn btn-danger btn-sm" onclick="app.eliminar(${item.id})">Borrar</a>
                </td>
                
                </tr>
                `;
            });
         
        })
        .catch((error)=>console.log(error));
    };
    //guardar los datos
    this.guardar = () => {
        var form = new FormData ();
        form.append("nombres", this.nombres.value);
        form.append("email", this.email.value);
        form.append("edad", this.edad.value);
        form.append("id", this.id.value);
       if (this.id.value === "") {
         fetch("../controllers/guardar.php",{
            method: "POST",
            body: form,
        })
        .then((res)=>res.json())
        .then((data)=>{
           //console.log(data);
           alert ("Creado con exito");
           this.listado();
           this.limpiar();
        })
        .catch((error)=>console.log(error));

        //actualizacion de los datos atra vez el id usando this.guardar datos
       }else{
         fetch("../controllers/actualizar.php",{
            method: "POST",
            body: form,
        })
        .then((res)=>res.json())
        .then((data)=>{
           //console.log(data);
           alert ("Actualizado con exito");
           this.listado();
           this.limpiar();
        })
        .catch((error)=>console.log(error));
       };
    };
    //editar los datos
    this.editar = (id) => {
        var form = new FormData();
        form.append("id",id);
        fetch("../controllers/editar.php", {
            method: "POST",
            body: form,
        })
        .then((res) => res.json())
        .then((data) => {
            this.id.value = data.id;
            this.nombres.value = data.nombres;
            this.email.value = data.email;
            this.edad.value = data.edad; 
        })
        .catch((error) => console.log(error));
    };
    //limpiar el campo de cada input
    this.limpiar =() =>{
        this.id.value ="";
        this.nombres.value = "";
        this.email.value = "";
        this.edad.value = "";
    };
    //eliminar los datos
    this.eliminar = (id)=>{
        var form = new FormData();
        form.append("id",id);
        fetch("../controllers/eliminar.php",{
            method: "POST",
            body: form,
           
        })
       .then((res)=>res.json())
            .then((data)=>{
           //console.log(data);
           alert("Borrado con exito");
           this.listado();
        })
        .catch((error)=>console.log(error))

    };
    
})();
// 👇 Ejecutar la función
app.listado();


