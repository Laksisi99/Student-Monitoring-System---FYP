<div class="modal fade" id="viewProjectsDetails" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">Project Of {{ $project->project_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="tab-content" id="myTabContent-2">
                    <table class="mb-3">
                        <tr>
                            <td>Project Name : </td>
                            <td>{{ $project->project_name }}</td>
                        </tr>
                        <tr>
                            <td>Project Club : </td>
                            <td>{{ $project->club_name }}</td>
                        </tr>
                        <tr>
                            <td>Project Chairman : </td>
                            <td>{{ $project->chairman_name }}</td>
                        </tr>
                        <tr>
                            <td>Vice Chairman : </td>
                            <td>{{ $project->vice_chairman_name }}</td>
                        </tr>

                        <tr>
                            <td>Secretary : </td>
                            <td>{{ $project->secretary_name }}</td>
                        </tr>

                        <tr>
                            <td>Remarks : </td>
                            <td>{{ $project->remarks ?: 'N/A' }}</td>
                        </tr>
                    </table>

                    <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel"
                        aria-labelledby="home-tab-2">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="data_table" class="display table" style="min-width: 845px">
                                    <thead>
                                        <tr>
                                            <th>Member Name</th>
                                            <th>Member Email Address</th>
                                            <th>Member Designation</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($project_members as $project_member)
                                        <tr>
                                            <td>{{ $project_member->member_name }}</td>
                                            <td>{{ $project_member->member_email }}</td>
                                            <td>{{ $project_member->user_designation }}</td>
                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-danger waves-effect waves-light"
                    data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
