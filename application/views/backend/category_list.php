

<?php $this->load->view("backend/sidebar"); ?>

<?php if ($this->session->flashdata('success')): ?>
    <div class="custom-alert custom-success">
        <span class="custom-close" onclick="this.parentElement.style.display='none';">&times;</span>
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor"><i class="fa fa-folder"></i> Category</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Category List</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row m-b-10">
            <div class="col-12">
                <button class="btn btn-info" data-toggle="modal" data-target="#addCategoryModal">
                    <i class="fa fa-plus"></i> Add Category
                </button>
            </div>
        </div>

        <div class="card card-outline-info">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="m-b-0 text-white"><i class="fa fa-list"></i> Category List</h4>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="categoryTable" class="display nowrap table table-hover table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category Type</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($categories as $item): ?>
                                <tr>
                                    <td><?= $item->id ?></td>
                                    <td><?= $item->category ?></td>
                                    <td><?= htmlspecialchars($item->name) ?></td>
                                    <td><?= word_limiter(strip_tags($item->description), 10) ?></td>

                                    <td>
                                        <?php if ($item->image): ?>
                                            <img src="<?= base_url('assets/images/category/'.$item->image) ?>"
                                                 width="60" height="50">
                                        <?php endif; ?>
                                    </td>

                                    <td><?= $item->status ?></td>

                                    <td>
                                        <button class="btn btn-info btn-sm editBtn"
                                            data-id="<?= $item->id ?>"
                                            data-category="<?= $item->category ?>"
                                            data-name="<?= htmlspecialchars($item->name) ?>"
                                            data-description="<?= htmlspecialchars($item->description) ?>"
                                            data-status="<?= $item->status ?>"
                                            data-image="<?= $item->image ?>">
                                            Edit
                                        </button>

                                        <button class="btn btn-success btn-sm viewBtn"
                                            data-id="<?= $item->id ?>"
                                            data-category="<?= $item->category ?>"
                                            data-name="<?= htmlspecialchars($item->name) ?>"
                                            data-description="<?= htmlspecialchars($item->description) ?>"
                                            data-status="<?= $item->status ?>"
                                            data-image="<?= base_url('assets/images/category/'.$item->image) ?>">
                                            View
                                        </button>

                                        <a href="<?= base_url('Med_Category/delete/'.$item->id) ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Are you sure?')">
                                           Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal">
    <div class="modal-dialog">
        <form action="<?= base_url('Med_Category/insert') ?>" method="post" enctype="multipart/form-data"
              class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title"><b>Add Category</b></h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">

                <div class="form-group">
                    <label><b>Category Type</b></label>
                    <select name="category" class="form-control" required>
                        <option value="ONCOLOGY">ONCOLOGY</option>
                        <option value="HEMATOLOGY">HEMATOLOGY</option>
                        <option value="NEUROLOGY">NEUROLOGY</option>
                        <option value="IMMUNOLOGY">IMMUNOLOGY</option>
                        <option value="NEPHROLOGY">NEPHROLOGY</option>
                        <option value="GASTROENTEROLOGY">GASTROENTEROLOGY</option>
                        <option value="CARDIOLOGY">CARDIOLOGY</option>
                        <option value="RARE DISEASE">RARE DISEASE</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><b>Name</b></label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label><b>Description</b></label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <label><b>Image</b></label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-group">
                    <label><b>Status</b></label>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-info">Save</button>
            </div>

        </form>
    </div>
</div>

<script>
$("#categoryTable").DataTable();

$(".editBtn").click(function() {

    $("#edit_id").val($(this).data("id"));
    $("#edit_name").val($(this).data("name"));
    $("#edit_description").val($(this).data("description"));
    $("#edit_status").val($(this).data("status"));
    $("#edit_category").val($(this).data("category"));

    let img = $(this).data("image");
    if (img) {
        $("#edit_current_image").attr("src", img).show();
    }

    $("#editCategoryModal").modal("show");
});
</script>
<script>
    // ENABLE FORM SUBMISSION INSIDE MODAL
    $(document).ready(function () {

        // on modal submit
        $("form").on("submit", function (e) {
            $(this).find("button[type=submit]").prop("disabled", true);
            return true;
        });

    });

    $("#categoryTable").DataTable();

    // EDIT BUTTON CLICK
    $(".editBtn").click(function() {

        $("#edit_id").val($(this).data("id"));
        $("#edit_name").val($(this).data("name"));
        $("#edit_description").val($(this).data("description"));
        $("#edit_status").val($(this).data("status"));
        $("#edit_category").val($(this).data("category"));

        let img = $(this).data("image");
        if (img) {
            $("#edit_current_image").attr("src", img).show();
        }

        // Show modal safely
        $("#editCategoryModal").modal("show");
    });
</script>


