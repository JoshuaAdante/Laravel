<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profiles List</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .profile-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .profile-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Profiles</h1>
                    <a href="{{ route('submit.form') }}" class="btn btn-primary">Add New Profile</a>
                </div>
                
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if($profiles->count() > 0)
                    <div class="row">
                        @foreach($profiles as $profile)
                            <div class="col-md-4 mb-4" id="profile-{{ $profile->id }}">
                                <div class="profile-card">
                                    <div class="profile-header">
                                        <h3>{{ $profile->first_name }} {{ $profile->last_name }}</h3>
                                        <p class="text-muted">Age: {{ $profile->age }}</p>
                                    </div>
                                    <div class="profile-details">
                                        <p><strong>Created:</strong> {{ $profile->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div class="profile-actions mt-3">
                                        <button class="btn btn-sm btn-warning me-2" onclick="editProfile({{ $profile->id }})">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteProfile({{ $profile->id }})">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        No profiles found. <a href="{{ route('submit.form') }}">Create the first profile</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editProfileForm">
                        <input type="hidden" id="editProfileId">
                        <div class="mb-3">
                            <label for="editFirstName" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="editFirstName" required>
                        </div>
                        <div class="mb-3">
                            <label for="editLastName" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="editLastName" required>
                        </div>
                        <div class="mb-3">
                            <label for="editAge" class="form-label">Age</label>
                            <input type="number" class="form-control" id="editAge" min="1" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="updateProfile()">Update Profile</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Axios for API calls -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <script>
        // Set up CSRF token for axios
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
        }

        // Edit Profile Function
        async function editProfile(id) {
            try {
                const response = await axios.get(`/api/profiles/${id}`);
                const profile = response.data.data;
                
                document.getElementById('editProfileId').value = profile.id;
                document.getElementById('editFirstName').value = profile.first_name;
                document.getElementById('editLastName').value = profile.last_name;
                document.getElementById('editAge').value = profile.age;
                
                const modal = new bootstrap.Modal(document.getElementById('editProfileModal'));
                modal.show();
            } catch (error) {
                alert('Error loading profile: ' + (error.response?.data?.message || error.message));
            }
        }

        // Update Profile Function
        async function updateProfile() {
            const id = document.getElementById('editProfileId').value;
            const formData = {
                first_name: document.getElementById('editFirstName').value,
                last_name: document.getElementById('editLastName').value,
                age: parseInt(document.getElementById('editAge').value)
            };

            try {
                const response = await axios.put(`/api/profiles/${id}`, formData);
                
                // Update the profile card in the DOM
                const profileCard = document.querySelector(`#profile-${id} .profile-header h3`);
                profileCard.textContent = `${formData.first_name} ${formData.last_name}`;
                
                const ageElement = document.querySelector(`#profile-${id} .profile-header .text-muted`);
                ageElement.textContent = `Age: ${formData.age}`;
                
                // Close modal and show success message
                const modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
                modal.hide();
                
                showAlert('Profile updated successfully!', 'success');
            } catch (error) {
                alert('Error updating profile: ' + (error.response?.data?.message || error.message));
            }
        }

        // Delete Profile Function
        async function deleteProfile(id) {
            if (!confirm('Are you sure you want to delete this profile? This action cannot be undone.')) {
                return;
            }

            try {
                await axios.delete(`/api/profiles/${id}`);
                
                // Remove the profile card from the DOM
                const profileElement = document.getElementById(`profile-${id}`);
                profileElement.remove();
                
                showAlert('Profile deleted successfully!', 'success');
                
                // Check if no profiles left
                const remainingProfiles = document.querySelectorAll('[id^="profile-"]');
                if (remainingProfiles.length === 0) {
                    const container = document.querySelector('.row');
                    container.innerHTML = '<div class="alert alert-info">No profiles found. <a href="{{ route("submit.form") }}">Create the first profile</a></div>';
                }
            } catch (error) {
                alert('Error deleting profile: ' + (error.response?.data?.message || error.message));
            }
        }

        // Show Alert Function
        function showAlert(message, type) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            const container = document.querySelector('.container .row').parentNode;
            container.insertBefore(alertDiv, container.firstChild.nextSibling);
            
            // Auto-remove alert after 5 seconds
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }
    </script>
</body>
</html>
