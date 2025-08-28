<?php

    require "./required/connection.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Notes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="//cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
</head>

<body>
  
 
<!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editModalLabel">Update Notes</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        

    <form action="index.php" method="post">
      <input type="hidden" name="idedit" id="idedit">
      <div class="mb-3">
        <label for="edittitle" class="form-label">Title</label>
        <input type="text" class="form-control" id="edittitle" name="edittitle" required>
      </div>
      <div class="mb-3">
        <label for="editdesc" class="form-label">Description</label>
        <textarea class="form-control" id="editdesc" name="editdesc" rows="3"></textarea>
      </div>

      <button type="submit" class="btn btn-primary mb-2">Update</button>
    </form>
      </div>  
    </div>
  </div>
</div>
  <?php
        require "./required/nav.php";

    ?>
  <div class="container my-4">
    <h1 style="text-align: center;">iNotes App</h1>
    <h3>Add a Note</h3>

    <form action="index.php" method="post">
      <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" required>
      </div>
      <div class="mb-3">
        <label for="desc" class="form-label">Description</label>
        <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
      </div>

      <button type="submit" class="btn btn-primary mb-2">Submit</button>
    </form>
    <?php

      if ($_SERVER['REQUEST_METHOD']=='POST')
      {
        if (isset($_POST['idedit'])) {
          $idedit = $_POST['idedit'];
          $edittitle = $_POST['edittitle'];
          $editdesc = $_POST['editdesc'];

          $update = " 
               UPDATE `notes`
               SET `title` = '$edittitle',`description` = '$editdesc'
               WHERE `id` = $idedit
               ";
               
         try 
          {
            $result = mysqli_query($con,$update);

              echo '
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>Success!</strong> Record update successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                ';

            } 
            catch (Exception $e)
            {
              die("Unable to Update recod: " .$e->getMessage());
                
            }           
                    

        }
        else {
          $title= $_POST["title"];
          $desc= $_POST["desc"];
        
      //  echo "Title = $title<br>";
      //  echo "Description = $desc<br>";
      
          $INOTES = "

              INSERT INTO `notes` (`title`,`description`)
              VALUES ('$title','$desc')";
              

          try 
          {
            $result = mysqli_query($con,$INOTES);

              echo '
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>Success!</strong> Record inserted successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                ';

            } 
            catch (Exception $e)
            {
              die("Unable to insert recod: " .$e->getMessage());
                
            }
      
        }
        
          
      }

      if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $delete = "DELETE FROM `notes` WHERE `id` = $id";

        try 
          {
            $result = mysqli_query($con,$delete);

              echo '
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>Success!</strong> Record delete successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                ';

            } 
            catch (Exception $e)
            {
              die("Unable to delete recod: " .$e->getMessage());
                
            }
      

      }

    ?>

  </div>
  <div class="container my-4">
    <h1> Display Notes</h1>
        <table class="table" id="myTable">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Title</th>
      <th scope="col">Description</th>
      <th scope="col">Time Stapm</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php 
        $INOTES ="SELECT * FROM notes";
        try {
          $result = mysqli_query($con,$INOTES);
          $num_rows = mysqli_num_rows($result);

          if ($num_rows >0)
          {
            while($row = mysqli_fetch_assoc($result))
            {
            echo '<tr>
              <th scope="row">'.$row['id'].'</th>
              <td>'.$row['title'].'</td>
              <td>'.$row['description'].'</td>
              <td>'.$row['timestamp'].'</td>
              <td> 
                <button type="submit" class="btn btn-sm btn-primary edit" id ="'.$row['id'].'">Edit</button>
                <button type="submit" class="btn btn-sm btn-danger delete" id ="'.$row['id'].'">Delete</button>
              </td>
            </tr>';
            }
          }
         } catch (Exception $e) {

          die("Unable to fetch recod: " .$e->getMessage());
        
        }
      ?>
    
  </tbody>
</table>
    
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
      <script src="//cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
      <script>
        let table = new DataTable('#myTable');
      </script>
      <script>

        edits = document.getElementsByClassName('edit'); 
        Array.from(edits).forEach((element) =>
        {
            element.addEventListener('click', (e) => 
            {
              tr = e.target.parentNode.parentNode;
              title = tr.getElementsByTagName('td')[0].innerText;
              desc = tr.getElementsByTagName('td')[1].innerText;
              
              edittitle.value = title;
              editdesc.value = desc;
              idedit.value = e.target.id;
              
              console.log(e.target.id);
              
              $("#editModal").modal('toggle')
            })
          
        })

        deletes = document.getElementsByClassName('delete');
        Array.from(deletes).forEach((element) =>
        {
            element.addEventListener('click', (e) =>{
              id = e.target.id;
              if (confirm("Are you want to delete ?")) 
                window.location = "index.php?delete="+id;
            })
        })


      </script>

</body>

</html>