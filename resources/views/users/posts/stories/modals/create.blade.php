<div class="modal fade" id="create-story">
    <div class="modal-dialog">
        <div class="modal-content border-secondary">
            <div class="modal-header border-secondary">
                <h3 class="h5 modal-title">
                    <i class="fa-solid fa-pen-to-square"></i>Create Story
                </h3>
            </div>
            <div class="modal-body">
                <form action="{{ route('story.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="body" class="form-label fw-bold">Body</label>
                        <textarea name="body" id="body" class="form-control" rows="3" placeholder="What's on your mind"></textarea>
                        {{-- Error --}}
                        @error('body')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Image</label>
                        <input type="file" name="image" id="image" class="form-control"
                            aria-describedby="image-info">
                        <div id="image-info" class="form-text">
                            The acceptable formats are jpeg, jpg, png, and gif only. <br>
                            Max file size is 1048kb
                        </div>
                        {{-- Error --}}
                        @error('image')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-secondary btn-sm">Post</button>
                </form>
            </div>
        </div>
    </div>
</div>
