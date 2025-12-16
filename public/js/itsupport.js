// Add Member functionality
document.querySelector(".add-btn").addEventListener("click", () => {
  alert("Add new member functionality")
})

// Edit button handlers
document.querySelectorAll(".btn-edit").forEach((button) => {
  button.addEventListener("click", function () {
    const row = this.closest("tr")
    const name = row.cells[1].textContent
    alert(`Edit member: ${name}`)
  })
})

// Delete button handlers
document.querySelectorAll(".btn-delete").forEach((button) => {
  button.addEventListener("click", function () {
    const row = this.closest("tr")
    const name = row.cells[1].textContent
    if (confirm(`Are you sure you want to delete ${name}?`)) {
      row.remove()
    }
  })
})

// Search functionality
document.querySelector(".search-box input").addEventListener("input", (e) => {
  const searchTerm = e.target.value.toLowerCase()
  const rows = document.querySelectorAll(".data-table tbody tr")

  rows.forEach((row) => {
    const text = row.textContent.toLowerCase()
    row.style.display = text.includes(searchTerm) ? "" : "none"
  })
})

// Logout functionality
document.querySelector(".logout-btn").addEventListener("click", () => {
  if (confirm("Are you sure you want to logout?")) {
    alert("Logout functionality")
  }
})