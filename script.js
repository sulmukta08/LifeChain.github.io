function loginHospital(event) {
  event.preventDefault();

  const name = document.getElementById('hospital_name').value;
  const password = document.getElementById('password').value;

  fetch('login.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      hospital_name: name,
      password: password
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      window.location.href = 'hospital.html'; // Redirect to dashboard
    } else {
      document.getElementById('result').innerText = data.message;
    }
  });
}
