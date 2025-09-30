<!-- Tender and Job Page UI Design Based on Provided Template -->
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Tender & Job Explorer
            <div class="form-group col-md-12">
                <input type="text" class="form-control rounded-input" id="searchTendersJobs" placeholder="Search Tenders, Jobs...">
            </div>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Tenders & Jobs</li>
        </ol>
    </section>

    <section class="container" style="width:100%;">
        <div class="category-container">
            <div class="category-list">
                <button class="scroll-btn scroll-left">&lt;</button>

                <div class="category-wrapper">
                    <div class="category-item" data-target="all">All</div>
                </div>
                <div class="category-wrapper">
                    <div class="category-item" data-target="tenders">Tenders</div>
                </div>
                <div class="category-wrapper">
                    <div class="category-item" data-target="jobs">Jobs</div>
                </div>

                <button class="scroll-btn scroll-right">&gt;</button>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <table class="table table-bordered table-striped">
                    <thead style="background-color:#1c4463; color:white;">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Posted By</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tenderJobTableBody">
                        <!-- Example Row -->
                        <tr>
                            <td>1</td>
                            <td class="cut-off-2lines">Website Development for School Management System</td>
                            <td><span class="label label-success">Tender</span></td>
                            <td>IT Services</td>
                            <td>XYZ School</td>
                            <td>2025-07-01</td>
                            <td><span class="badge bg-green">Open</span></td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="#">Details</a>
                                <a class="btn btn-sm btn-success" href="#">Apply</a>
                            </td>
                        </tr>
                        <!-- More Rows Here -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <button class="btn btn-primary" data-toggle="modal" data-target="#createTenderModal">Create Tender</button>
            </div>
            <div class="col-md-6">
                <button class="btn btn-success" data-toggle="modal" data-target="#createJobModal">Create Job</button>
            </div>
        </div>
    </section>
</div>

<!-- Modal Templates -->
<div class="modal fade" id="createTenderModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">New Tender</h4>
            </div>
            <div class="modal-body">
                <form id="tenderForm">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" class="form-control rounded-input" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select type="text" class="form-control rounded-select" name="category">
                            <option value="IT">IT Services</option>
                            <option value="Construction">Construction</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control rounded-input" name="description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" class="form-control rounded-input" name="deadline">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Submit Tender</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createJobModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h4 class="modal-title">New Job Posting</h4>
            </div>
            <div class="modal-body">
                <form id="jobForm">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" class="form-control rounded-input" name="jobTitle" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select type="text" class="form-control rounded-select" name="jobCategory">
                            <option value="Teaching">Teaching</option>
                            <option value="Admin">Administration</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control rounded-input" name="jobDescription" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" class="form-control rounded-input" name="jobDeadline">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success">Submit Job</button>
            </div>
        </div>
    </div>
</div>
