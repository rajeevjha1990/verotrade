 <?php include_once("../includes/header.php"); ?>
 <style>
     .container {
         margin-top: 5vh;
         padding: 20px;
         min-height: 200px;
         height: fit-content;
         background: rgba(202, 196, 196, 0.39);
         color: white;
         backdrop-filter: blur(10px);
         /* blur background */
         -webkit-backdrop-filter: blur(10px);

         font-size: 1.2em;
         border-radius: 20px;
         width: 60%;
         box-shadow: 0 0 20px rgba(255, 204, 0, 0.3);

     }

     @media (max-width: 780px) {
         .container {
             width: 95%;
         }
     }

     /* .dashboard {
         display: flex;
         justify-content: center;
         align-items: center;
         width: 100%;

     } */

     /* Only apply borders to table body cells */
     .custom-table tbody td,
     th {
         text-align: center;
         border-bottom: 2px solid black;
         padding: 15px;

     }
.custom-table{
    align-self: center;
    justify-self: center;
    width: 100%;

}

     .table-wrapper {
        align-self: center;
         overflow-x: auto;
         overflow-y: auto;
         width: 90%;
         max-height: 400px;        
         margin: 0 auto;
     }
     .table-footer {
  text-align: center;
  background-color: rgba(202, 196, 196, 0.39);
  color: white;
  padding: 10px;
  width: 90%;
  margin: 0 auto;
  border-radius: 0 0 10px 10px;
}

 </style>
 <div class="container">
     <div class="row">
         <button onclick="history.back()" class="btn btn-warning end">Go Back <i class="fas fa-reply me-2"></i></button>
         <br>
         <div class="dashboard">
             <?php if ($dbcon->countRows("user" ,  "`ref_by`='{$userData['ref_code']}'") > 0) { ?>
             <div class="table-wrapper">
                 <table class="custom-table">
                     <thead>
                         <tr>
                             <th>Sl. No.</th>
                             <th>Username</th>                             
                             <th>Phone</th>
                             <th>User Id</th>
                         </tr>
                     </thead>

                     <tbody>
                         <?php 
                                $i = 1;
                                foreach ($dbcon->fetch("user", "`ref_by`='{$userData['ref_code']}'", "id", "DESC") as $fetchdata) {
                            ?>
                                 <tr>
                                     <td><?php echo $i; ?> </td>
                                     <td style="width: fit-content;"> <?php echo $fetchdata['username']; ?></td>                                     
                                     <td><?php echo $fetchdata['phone']; ?></td>
                                     <td><?php echo $fetchdata['userid']; ?></td>
                                 </tr>
                                 
                         <?php $i++;
                                }
                             ?>
                     </tbody>
                 </table>
             </div>
             
             <div class="table-footer">
  <p>Records: <?php echo $i - 1; ?></p>
</div>
<?php }else{ ?>
 <p class="text-center pt-4">No Reffered User Found.</p>
<?php } ?>
         </div>
     </div>
 </div>
 <?php include_once("../includes/footer.php"); ?>