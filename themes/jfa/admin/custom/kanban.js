        function drag(ev) {
            ev.dataTransfer.setData("text", ev.target.id);
        }

        function allowDrop(ev) {
            ev.preventDefault();
        }

        function drop(ev) 
        {
            ev.preventDefault();
            var data = ev.dataTransfer.getData("text");
            var leStatutAvant = $("#"+data).data("statut");            
            
            ev.currentTarget.appendChild(document.getElementById(data));

            // -------------------------
            // ELEMENTS AVPRES
            // -------------------------
            var targetID= ev.currentTarget.id;//ev.target.id;         
            var targetIDStatut= ""; 
            if (targetID != "")
            {   
                targetIDStatut= $("#"+targetID).data("statut");            
            }
            // console.log("targetID = "+targetID);
            // console.log("ev.currentTarget.id",ev.currentTarget.id);

            $("#"+data).removeClass("bl-"+leStatutAvant);
            //console.log("#"+data+" on lui removeClass(bl-"+leStatutAvant+")");            
            $("#"+data).addClass("bl-"+targetIDStatut);//leStatutNouveau);
            //console.log("#"+data+" on lui addClass(bl-"+targetIDStatut+")");

            $("#"+data).data("statut",targetIDStatut);
            $("#"+data).attr("data-statut",targetIDStatut);
        }

        function createTask(){
            var x = document.getElementById("inprogress");
            var y = document.getElementById("done");
            var z = document.getElementById("create-new-task-block");
            if (x.style.display === "none") {
                x.style.display = "block";
                y.style.display = "block";
                z.style.display = "none";
            } else {
                x.style.display = "none";
                y.style.display = "none";
                z.style.display = "flex";
            }
        }

        function saveTask(){
            // var saveButton = document.getElementById("save-button");
            // var editButton = document.getElementById("edit-button");
            // if (saveButton.style.display === "none") {
            //     saveButton.style.display = "block";
            //     editButton.style.display = "none";
            // } else{
            //     saveButton.style.display = "none";
            //     editButton.style.display = "block";
            // }

            var todo = document.getElementById("todo");
            var taskName = document.getElementById("task-name").value;
            todo.innerHTML += `
            <div class="task" id="${taskName.toLowerCase().split(" ").join("")}" draggable="true" ondragstart="drag(event)">
                <span>${taskName}</span>
            </div>
            `
        }

        function editTask(){
            var saveButton = document.getElementById("save-button");
            var editButton = document.getElementById("edit-button");
            if (saveButton.style.display === "none") {
                saveButton.style.display = "block";
                editButton.style.display = "none";
            } else{
                saveButton.style.display = "none";
                editButton.style.display = "block";
            }
        }
        