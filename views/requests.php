<?php

require_once '../config/auth.php';
require_once '../config/Database.php';
require_once '../models/Friend.php';

$database = new Database();
$db = $database->connect();

$friend = new Friend($db);

$requests = $friend->getPendingRequests(
    $_SESSION['user_id']
);

?>

<?php require_once 'header.php'; ?>

<div class="row pt-4 justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Incoming Friend Requests</h4>
            <span class="badge bg-primary rounded-pill px-3"><?php echo count($requests); ?> New</span>
        </div>

        <?php if (count($requests) > 0): ?>
            <?php foreach ($requests as $request): ?>
                <div class="card border mb-3">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 52px; height: 52px;">
                                    <span
                                        class="fw-bold text-primary h5 mb-0"><?php echo strtoupper(substr($request['name'], 0, 1)); ?></span>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 h5"><?php echo htmlspecialchars($request['name']); ?></h6>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($request['email']); ?></p>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <form action="../controllers/FriendController.php" method="POST">
                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                    <button type="submit" name="accept_request"
                                        class="btn btn-primary fw-bold px-4 rounded-pill">
                                        Accept
                                    </button>
                                </form>
                                <button type="button" class="btn btn-outline-danger px-4 rounded-pill fw-bold"
                                    data-bs-toggle="modal" data-bs-target="#declineModal"
                                    data-request-id="<?php echo $request['id']; ?>"
                                    data-request-name="<?php echo htmlspecialchars($request['name']); ?>">
                                    Decline
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card border border-dashed py-5 text-center">
                <div class="mb-3">
                    <span class="display-6 text-muted opacity-50">✉️</span>
                </div>
                <h5 class="text-muted fw-normal">No pending requests at the moment.</h5>
                <p class="text-muted small">When people send you a friend request, they'll appear here.</p>
                <div class="mt-2">
                    <a href="friends.php" class="btn btn-sm btn-outline-primary px-4">Find Friends</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="declineModal" tabindex="-1" aria-labelledby="declineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="declineModalLabel">Decline Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <p class="mb-0">Are you sure you want to decline the friend request from <span id="requestName"
                        class="fw-bold"></span>?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Keep</button>
                <a href="#" id="declineConfirmBtn" class="btn btn-danger rounded-pill px-4 fw-bold">Decline</a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const declineModal = document.getElementById('declineModal');
        if (declineModal) {
            declineModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const requestId = button.getAttribute('data-request-id');
                const requestName = button.getAttribute('data-request-name');

                const modalNameSpan = declineModal.querySelector('#requestName');
                const confirmBtn = declineModal.querySelector('#declineConfirmBtn');

                modalNameSpan.textContent = requestName;
                confirmBtn.href = `../controllers/FriendController.php?decline=${requestId}`;
            });
        }
    });
</script>

<?php require_once 'footer.php'; ?>