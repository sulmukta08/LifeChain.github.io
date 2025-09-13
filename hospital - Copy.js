function search() {
  const value = document.getElementById('search-box').value;
  document.getElementById('search-result').innerText = "Search for: " + value;
  // You can make a fetch call to a real search API later
}
