<div class="modal fade" id="householdModal" tabindex="-1" aria-labelledby="householdTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bl-modal-header">
                <h2 class="modal-title" id="householdTitle">Household</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div id="householdError" class="alert alert-danger d-none" role="alert"></div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7"><div class="hh-box"><strong>Full Address:</strong> <span id="hhAddress">—</span></div></div>
                    <div class="col-md-5"><div class="hh-box"><strong>Primary Contact:</strong> <span id="hhContact">—</span></div></div>
                </div>

                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="text-muted small">Hazard classification:</span>
                    <span id="hhRisk" class="risk-pill"></span>
                </div>

                <section class="hh-members" aria-labelledby="hhMembersTitle">
                    <h3 class="hh-members-title" id="hhMembersTitle">Registered Household Members</h3>
                    <div class="table-responsive">
                        <table class="table bl-table">
                            <thead>
                                <tr><th scope="col">Full Name</th><th scope="col">Age</th><th scope="col">Gender</th><th scope="col">Occupation</th><th scope="col">Special Needs</th></tr>
                            </thead>
                            <tbody id="hhRows"></tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>