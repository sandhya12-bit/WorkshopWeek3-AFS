console.log("courses.js loaded");

const modal = document.getElementById("course-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");
const courseResults = document.getElementById("course-results");

const emptyState = `
    <p class="col-span-full rounded-lg bg-white p-8 text-center text-gray-500 shadow-sm">
        No courses found.
    </p>
`;

/* ---------- Modal ---------- */

function openModal() {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
}

function closeModal() {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
}

// Open the modal and load the delete confirmation from the server
async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    openModal();

    try {
        const response = await fetch(`/courses/${id}/delete`);
        if (!response.ok) throw new Error("Could not load content");

        modalBody.innerHTML = await response.text();
    } catch {
        modalBody.innerHTML = "Failed to load content";
    }
}

// Close the modal (X button, Cancel button, or click outside)
document.addEventListener("click", (e) => {
    if (
        e.target.closest(".modal-close, [data-modal-close]") ||
        e.target === modal
    ) {
        closeModal();
    }
});

/* ---------- Delete ---------- */

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`/courses/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        // Remove the card and close the modal
        document.querySelector(`[data-course-card="${id}"]`)?.remove();

        // Show the empty state if no cards are left
        if (courseResults.children.length === 0) {
            courseResults.innerHTML = emptyState;
        }

        closeModal();
    } catch (error) {
        console.error(error);
        alert("Could not delete the course. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

/* ---------- Debounced search ---------- */

const searchInput = document.getElementById("search");
let controller = null;
let timeoutId;

// Wait 300ms after the user stops typing before sending the request
searchInput.addEventListener("input", () => {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(searchCourseRequest, 300);
});

async function searchCourseRequest() {
    // Cancel the previous request if it is still running
    if (controller) controller.abort();
    controller = new AbortController();

    const params = new URLSearchParams({ search: searchInput.value });

    const options = {
        headers: {
            Accept: "application/json",
            "X-Requested-With": "XMLHttpRequest",
        },
        signal: controller.signal,
    };

    try {
        const response = await fetch(`/courses?${params}`, options);
        if (!response.ok) {
            throw new Error(`Server responded with: ${response.status}`);
        }

        renderCourses(await response.json());
    } catch (error) {
        // An aborted request is expected, not a real error
        if (error.name === "AbortError") return;
        console.error(error);
    }
}

// Render the JSON data as cards (same structure as components/course-card.blade.php)
function renderCourses(courses) {
    if (courses.length === 0) {
        courseResults.innerHTML = emptyState;
        return;
    }

    courseResults.innerHTML = courses.map(buildCourseCard).join("");
}

const difficultyClasses = {
    Easy: "bg-green-100 text-green-800",
    Medium: "bg-yellow-100 text-yellow-800",
    Hard: "bg-red-100 text-red-800",
};

function buildCourseCard(course) {
    const badge = difficultyClasses[course.difficulty] ?? "bg-gray-100 text-gray-800";
    const description = course.description
        ? escapeHtml(course.description)
        : "No description provided.";

    return `
        <article data-course-card="${course.id}" class="flex flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-start justify-between gap-3">
                <h2 class="text-lg font-semibold text-gray-900">${escapeHtml(course.name)}</h2>
                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-medium ${badge}">${escapeHtml(course.difficulty)}</span>
            </div>

            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-gray-600">${description}</p>

            <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-700">
                <span><span class="text-gray-500">Duration:</span> ${course.duration} weeks</span>
                <span><span class="text-gray-500">Fee:</span> ${formatFee(course.fee)}</span>
                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium ${course.is_active ? "bg-green-100 text-green-800" : "bg-gray-200 text-gray-700"}">${course.is_active ? "Active" : "Inactive"}</span>
            </div>

            <div class="mt-5 flex gap-2 border-t border-gray-100 pt-4">
                <a href="/courses/${course.id}" class="rounded-md bg-blue-50 px-3 py-1.5 text-sm font-medium text-blue-700 hover:bg-blue-100">View</a>
                <a href="/courses/${course.id}/edit" class="rounded-md bg-amber-50 px-3 py-1.5 text-sm font-medium text-amber-700 hover:bg-amber-100">Edit</a>
                <button type="button" data-id="${course.id}" onclick="openDeleteModal(this)" class="rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
            </div>
        </article>
    `;
}

// 1200 -> "1,200.00" (same as number_format in Blade)
function formatFee(fee) {
    return Number(fee).toLocaleString("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

// Prevent XSS, since course data is user-provided
function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}