<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container mt-2">
        <div class="row mb-3 col-md-3">
            <h2>Employee Details</h2>
            <button type='button' class='btn btn-primary btn-small add-modal' data-bs-toggle='modal' data-bs-target='#addModal'>Add New Employee</button>
        </div>
        <div class="row mb-3 mt-2">
            <div class="col-md-6">
                <input type="text" class="form-control" name="search" id="search"  placeholder="Search employee" autocomplete="off">
            </div>

            <div class="col-md-6 text-end">
                <a href="export.php" class="btn btn-primary" id="export-csv">Export Csv</a>
            </div>
                
        </div>
        <div class="row mt-2">
            <div class="toast-container position-fixed" style="display:none">
                <div id="ajaxToast" class="toast d-flex">
                    <div class="toast-body text-white">
                    </div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <div class="row mt-3" id="table-data"></div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title">Add New Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <div class="form-group">
                    <label >Name</label>
                    <input type="text" class="form-control name-error" id="name">
                    <span class="text-danger" id="name-error"></span>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email"  class="form-control" id="email">
                    <span class="email-error text-danger" id="email-error"></span>
                </div>
                <div class="form-group">
                    <label for="">Phone</label>
                    <input type="text"  class="form-control" id="phone">
                    <span class="phone-error text-danger" id="phone-error"></span>
                </div>
                <div class="form-group">
                    <label for="">Designation</label>
                    <input type="text" class="form-control" id="designation">
                    <span class="designation-error text-danger" id="designation-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="">Date of Join</label>
                    <input type="date" class="form-control" id="date">
                    <span class="date-error text-danger" id="date-error"></span>
                </div>
                <div class="form-group">
                    <label for="">Upload Image</label>
                    <input type="file" class="form-control" id="image">
                    <span class="photo-error text-danger" id="photo-error"></span>
                </div>
                
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" id="form-submit">Save</button>
            </div>
            </div>
        </div>
    </div>

    <!-- create delete modal -->
     <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title">Delete Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <div class="form-group">
                    Are you confirm delete this record? 
                </div>
                
                
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="confirm-delete">Yes</button>
            </div>

            </div>
        </div>
    </div>

    <!-- edit modal -->
     <div class='modal fade' id='editModal' tabindex='-1' aria-hidden='true'>
        <div class='modal-dialog'>
            <div class='modal-content'>

            <!-- Modal Header -->
            <div class='modal-header'>
                <h5 class='modal-title'>Update Employee</h5>
                <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
            </div>

            <!-- Modal Body -->
            <div class='modal-body edit-modal-body'>
                
            </div>

            <!-- Modal Footer -->
            <div class='modal-footer'>
                <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
                <button type='button' class='btn btn-success' id='edit-submit'>Save</button>
            </div>

            </div>
        </div>
    </div>

    <script type="text/javascript">

        function showToastMessage(message, type) {
            let toastEl = $('#ajaxToast');
            let body = toastEl.find('.toast-body');

            body.text(message);

            toastEl.removeClass('text-bg-success text-bg-danger');

            if(type === 'success') {
                toastEl.addClass('text-bg-success');
            } else {
                toastEl.addClass('text-bg-danger');
            }

            let toast = new bootstrap.Toast(toastEl[0], { delay: 3000 });
            toast.show();
        }
        $(document).ready(function(){
            

            let currentColumn = 'id';
            let currentOrder = 'asc';
            let search="";
            let page=1;

            function loadData(){
                $.ajax({
                    url:"ajax/ajax-load.php",
                    type:"POST",
                    data: {page_no : page ,
                        search_value :search,
                        column_data : currentColumn,
                        order_data : currentOrder
                    },
                    success: function(response){
                        //console.log(response);
                        $('#table-data').html(response);
                    }
                })
            }
            loadData();

            $("#form-submit").on('click',function(e){
                //e.preventDefault();

                var name    = $('#addModal #name').val();
                var email   = $('#addModal #email').val();
                var phone   = $('#addModal #phone').val();
                var designation = $('#addModal #designation').val();
                var date = $('#addModal #date').val();

                if(name == ''){
                    $('.name-error').addClass('is-invalid')
                    $('#name-error').html('Name is not defined');
                }
                if(email == ''){
                    $('#email').addClass('is-invalid')
                    $('#email-error').html('Email is not defined');
                }
                if(phone == ''){
                    $('#phone').addClass('is-invalid')
                    $('#phone-error').html('Phone is not defined');
                }
                if(designation == ''){
                    $('#designation').addClass('is-invalid')
                    $('#designation-error').html('Designation is not defined');
                }
                if(date  == ''){
                    $('#date').addClass('is-invalid')
                    $('#date-error').html('date is not defined');
                }

                let formData = new FormData();

                formData.append('name', name);
                formData.append('email', email);
                formData.append('phone', phone);
                formData.append('designation', designation);
                formData.append('join_date', date);


                let image = $('#addModal #image')[0].files[0];
                formData.append('image', image);
                if(name != '' && email !='' && phone !='' && designation !='' && date !=''){
                    
                    $.ajax({
                            url : "ajax/ajax-insert-data.php",
                            type: "POST",
                            data : formData,
                            contentType:false,
                            processData:false,
                            success : function(res){
                                console.log(res);
                                if (res == 1 ) {
                                    console.log(215)
                                    loadData();   
                                    let modalEl = document.getElementById('addModal');
                                    let modal = bootstrap.Modal.getInstance(modalEl);
                                    modal.hide();

                                    $("#addModal input").val("");
                                    $('body').removeClass('modal-open');
                                    $('.modal-backdrop').remove();
                                    $(".toast-container").css("display", "block");
                                    showToastMessage('Employee added Succesfully', 'success');

                                } else {
                                    if(res == 'email_error'){
                                        $('#email').addClass('is-invalid')
                                        $('#email-error').html('Email already exists');
                                    }
                                    if(res == 'phone_error'){
                                        $('#phone').addClass('is-invalid')
                                        $('#phone-error').html('Phone number already exists');
                                    }
                                    else{
                                        $(".toast-container").css("display", "block");
                                        showToastMessage('Insert data failed', 'error');
                                    }
                                    
                                }
                                
                            }
                        })
                }


            });

            //remove error validation

            $('#addModal').on('hidden.bs.modal',function(){
                $('#addModal input').val('');

                $('#addModal input').removeClass('is-invalid');

                $('#name-error').html('');
                $('#email-error').html('');
                $('#phone-error').html('');
                $('#designation-error').html('');
                $('#date-error').html('');
            });

            //delete form data
            var emp_id = '';
            var image_path ="";
            let deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            let editModal = new bootstrap.Modal(document.getElementById('editModal'));
            $(document).on("click",".delete-modal",function(e){
                e.preventDefault();
                //console.log(856)
                emp_id = $(this).data("id");
                image_path = $(this).data("img");
            
            });

            $('#confirm-delete').on('click',function(e){
                e.preventDefault();
                $.ajax({
                    url: 'ajax/ajax-delete.php',
                    type: 'POST',
                    data :{id: emp_id,
                        image:image_path
                    },
                    success : function(reponse){
                        
                        deleteModal.hide();
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();
                        $(".toast-container").css("display", "block");
                        showToastMessage('Delete Data Successfully', 'error');
                        loadData(); 
                        
                    }
                })
            });

            //edit modal
            $(document).on("click",".edit-modal",function(e){
                emp_id = $(this).data('eid');

                $.ajax({
                    url: "ajax/ajax-update-load.php",
                    type: "POST",
                    data:{
                        id:emp_id
                    },
                    success: function(response){
                        $('.edit-modal-body').html(response);
                    }
                });
            });
            $('#edit-submit').on('click',function(e){
                let edit_id  = $('#edit-id').val();
                let name  = $('#edit_name').val();
                let email  = $('#edit_email').val();
                let phone  = $('#edit_phone').val();
                let designation  = $('#edit_designation').val();
                let date  = $('#edit_date').val();
                let prev_img = $('#prev_img').val();

                if(name == ''){
                    $('.edit_name').addClass('is-invalid')
                    $('#name-error').html('Name is not defined');
                }
                if(email == ''){
                    $('#edit_email').addClass('is-invalid')
                    $('#email-error').html('Email is not defined');
                }
                if(phone == ''){
                    $('#edit_phone').addClass('is-invalid')
                    $('#phone-error').html('Phone is not defined');
                }
                if(designation == ''){
                    $('#edit_designation').addClass('is-invalid')
                    $('#designation-error').html('Designation is not defined');
                }
                if(date  == ''){
                    $('#edit_date').addClass('is-invalid')
                    $('#date-error').html('date is not defined');
                }

                let formData = new FormData();

                formData.append('id', edit_id);
                formData.append('name', name);
                formData.append('email', email);
                formData.append('phone', phone);
                formData.append('designation', designation);
                formData.append('join_date', date);
                formData.append('prev_img', prev_img);

                let image = $('#edit-image')[0].files[0];
                formData.append('image', image);


                if(name != '' && email !='' && phone !='' && designation !='' && date !=''){
     
                    $.ajax({
                        url: "ajax/ajax-update-form.php",
                        type: "POST",
                        data:formData,
                        contentType:false,
                        processData:false,
                        success: function(res){
                            console.log(res)
                            if(res == 1){
                                editModal.hide();
                                $('body').removeClass('modal-open');
                                $('.modal-backdrop').remove();
                                $(".toast-container").css("display", "block");
                                showToastMessage('Update Data Successfully', 'success');
                                loadData(); 
                            }
                            
                        }
                    })

                }

            });
            
            //pagination

            $(document).on("click",".pagination .page-link",function(e){
                e.preventDefault();
                
                page = $(this).attr("id");
                console.log(page);
                loadData();
            });

             // Search data
            $('#search').on('keyup',function(){
                search = $(this).val();
                //console.log(search_term);

                loadData();
            });

            //Sort data

            $(document).on('click','.sort', function(e){
                e.preventDefault();
                currentColumn = $(this).data("column");
                currentOrder = $(this).data("order") === "asc" ? "desc" : "asc";

                // update order attribute
                $(this).data("order", currentOrder);
                    loadData();
            })

        })
    </script>
</body>
</html>