<div style="display:flex; justify-content:center; align-items:center; gap:5px;">

    <!-- View Button -->
    <a href="{{ $viewroute ?? '#' }}" 
       class="btn btn-sm btn-primary"
       style="color: #fff;">
        <i class="bi bi-eye"></i>
    </a>

    <!-- Edit Button -->
    <a href="{{ $editroute ?? '#' }}" 
       class="btn btn-sm"
       style="background-color: #00B074; border-color: #00B074; color: #fff;">
        <i class="bi bi-pencil-square"></i>
    </a>

    <!-- Delete Button -->
    <form action="{{ $deleteroute ?? '#' }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger"
                onclick="return confirm('Are you sure you want to delete this record?')">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>
