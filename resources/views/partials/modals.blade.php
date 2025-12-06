<!-- Stats Modal -->
<div class="modal-overlay" id="statModal">
    <div class="modal-container">
        <div class="modal-header">
            <button class="modal-close">
                <i class="fas fa-times"></i>
            </button>
            <h2 class="modal-title">Statistic Details</h2>
        </div>
        <div class="modal-body">
            <div class="modal-content">
                <!-- Content will be inserted via JavaScript -->
            </div>
        </div>
    </div>
</div>

<!-- Mission Modal -->
<div class="modal-overlay" id="missionModal">
    <div class="modal-container">
        <div class="modal-header">
            <button class="modal-close">
                <i class="fas fa-times"></i>
            </button>
            <h2 class="modal-title">Mission Area Details</h2>
        </div>
        <div class="modal-body">
            <div class="modal-content">
                <!-- Content will be inserted via JavaScript -->
            </div>
        </div>
    </div>
</div>

<!-- Project Modal -->
<div class="modal-overlay" id="projectModal">
    <div class="modal-container">
        <div class="modal-header">
            <button class="modal-close">
                <i class="fas fa-times"></i>
            </button>
            <span class="modal-category">🌳 Forest Restoration</span>
            <h2 class="modal-title">Project Title</h2>
        </div>
        <div class="modal-body">
            <div class="modal-image">
                <img src="" alt="Project Image">
            </div>
            <div class="modal-content">
                <!-- Content will be inserted via JavaScript -->
            </div>
            <div class="modal-stats">
                <div class="modal-stat">
                    <h4>50,000+</h4>
                    <p>Trees Planted</p>
                </div>
                <div class="modal-stat">
                    <h4>200+</h4>
                    <p>Green Jobs Created</p>
                </div>
                <div class="modal-stat">
                    <h4>15,000</h4>
                    <p>Tonnes CO₂ Reduced</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="{{ route('donate') }}" class="btn-donate">
                <i class="fas fa-heart"></i> Support This Project
            </a>
        </div>
    </div>
</div>

<!-- Team Modal -->
<div class="modal-overlay" id="teamModal">
    <div class="modal-container">
        <div class="modal-header">
            <button class="modal-close">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-image" style="width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 20px;">
                <img src="" alt="Team Member" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <h2 class="modal-title">Team Member Name</h2>
            <p class="modal-subtitle">Position</p>
        </div>
        <div class="modal-body">
            <div class="modal-content">
                <!-- Content will be inserted via JavaScript -->
            </div>
            <div class="modal-stats">
                <div class="modal-stat">
                    <h4>15+</h4>
                    <p>Years Experience</p>
                </div>
                <div class="modal-stat">
                    <h4>50+</h4>
                    <p>Projects Led</p>
                </div>
                <div class="modal-stat">
                    <h4>8</h4>
                    <p>Zones Covered</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="{{ route('contact') }}" class="btn-join">
                <i class="fas fa-envelope"></i> Contact This Team Member
            </a>
        </div>
    </div>
</div>
