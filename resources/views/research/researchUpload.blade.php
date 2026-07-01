@extends('layout.app')

@section('content')

    <!-- Upload Form Section -->
    <div class="container mt-4">
        <div class="card p-4">
            <h4 class="mb-3">Submit New Research</h4>

            <form action="{{}}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Title Input -->
                <div class="mb-3">
                    <label for="title" class="form-label">Research Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Enter research title" required>
                </div>

                <!-- Category Dropdown -->
                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select name="category" id="category" class="form-select" required>
                        <option value="">Select Category</option>
                        <option value="International">International</option>
                        <option value="Domestic">Domestic</option>
                    </select>
                </div>

                <!-- File Upload -->
                <div class="mb-3">
                    <label for="file" class="form-label">Upload File (PDF)</label>
                    <input type="file" name="file" id="file" class="form-control" accept=".pdf" required>
                </div>

                <!-- Visibility Radio Buttons -->
                <div class="mb-3">
                    <label class="form-label">Visibility</label>
                    <div class="form-check">
                        <input type="radio" name="visibility" id="public" value="Public" class="form-check-input" checked>
                        <label for="public" class="form-check-label">Public</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="visibility" id="private" value="Private" class="form-check-input">
                        <label for="private" class="form-check-label">Private</label>
                    </div>
                </div>

                <!-- Description Text Area -->
                <div class="mb-3">
                    <label for="description" class="form-label">Research Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Provide a brief description..." required></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Upload Research</button>
            </form>
        </div>
    </div>

@endsection