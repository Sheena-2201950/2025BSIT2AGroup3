<?php
// /beds/bed_management.php
// Make sure /views/sidebar.php exists. Example path from this file: __DIR__ . '/../views/sidebar.php'
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Bed Availability & Management</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
        a {
            text-decoration: none; 
            color: white; 
        }
        a:hover {
            text-decoration: none; 
            color: #a9a9f1ff; 
        }
            header {
            background-color: #4A90E2;
            display: flex;
            justify-content: space-between;
            padding: 20px 40px; 
            height: 80px;   
            align-items: center;
            color: white;
        }
        .logo {
            display: flex;
            align-items: center; 
            max-width: 320px;
            height: 100%; 
        }

        .logo h1 {
            margin: 0;
            font-weight: 600;
        }

        nav ul {
            list-style: none;
            display: flex;
            padding: 0;
        }

        nav ul li {
            margin: 0 40px;
            font-weight: 500;
            cursor: pointer;
            font-size: 30px;}

  * { box-sizing: border-box; }
  body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f5f6fa;
    color: #1a1a1a;
    display: flex;
    min-height: 100vh;
    flex-direction: column;
  }

  /* Sidebar */
  .sidebar {
    width: 240px;
    background: #E0E0F4;
    color: #1C1CA0;
    display: flex;
    flex-direction: column;
    padding-top: 20px;
  }
  .sidebar h2 {
    text-align: center;
    margin: 0 0 24px;
    font-size: 28px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  .sidebar a {
    padding: 12px 20px;
    color: #1C1CA0;
    text-decoration: none;
    display: flex;
    align-items: center;
    font-size: 15px;
    gap: 10px;
    border-radius: 8px;
    margin: 0 10px 6px;
  }
  .sidebar a:hover, .sidebar a.active {
    background: #2d3b4f;
    color: #fff;
  }

  /* Main column */
  .main {
    flex: 1;
    display: flex;

  }

  /* Header */
  .header {
    height: 60px;
    background: #fff;
    border-bottom: 1px solid #ddd;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 16px;
  }
  .header .left { font-size: 14px; color: #666; }
  .header .right img { width: 35px; height: 35px; border-radius: 50%; }

  /* Content */
  .content { padding: 20px; overflow-y: auto; }

  .floor {
    margin-bottom: 20px;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #ddd;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  }
  .floor h2 {
    background: #007bff;
    color: white;
    padding: 12px 16px;
    margin: 0;
    font-size: 16px;
    cursor: pointer;
    display: flex; align-items: center; justify-content: space-between;
  }

  .beds {
    padding: 18px;
    display: none;
    grid-template-columns: repeat(6, 1fr);
    gap: 15px;
    justify-items: center;
  }

  /* Bed card */
  .bed {
    width: 100%;
    max-width: 130px;
    min-height: 92px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border-radius: 16px;
    color: #fff;
    cursor: pointer;
    padding: 16px 10px;
    text-align: center;
    transition: transform .1s ease;
  }
  .bed:hover { transform: translateY(-2px); }
  .bed .icon { font-size: 28px; }
  .bed .label { font-size: 14px; font-weight: 700; }

  .bed.available { background: #28a745; }
  .bed.occupied  { background: #dc3545; }

  /* Popup Menu */
  .popup-menu {
    background: #fff;
    border: 1px solid #ccc;
    position: absolute;
    z-index: 20;
    display: none;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    overflow: hidden;
    min-width: 160px;
  }
  .popup-menu button {
    display: block;
    padding: 10px 12px;
    border: none;
    background: white;
    width: 100%;
    text-align: left;
    cursor: pointer;
    font-size: 14px;
  }
  .popup-menu button:hover { background: #f3f4f6; }

  /* Modal */
  .modal {
    display: none;
    position: fixed;
    z-index: 30;
    inset: 0;
    background-color: rgba(0,0,0,0.45);
    padding: 24px;
  }
  .modal-content {
    background: #fff;
    padding: 18px;
    border-radius: 12px;
    max-width: 420px;
    margin: 6% auto;
    box-shadow: 0 10px 24px rgba(0,0,0,0.25);
    border: 1px solid #ddd;
  }
  .modal-content h3 { margin: 0 0 12px; }
  .close { float: right; font-size: 20px; cursor: pointer; color: #666; }
  .field { margin-bottom: 10px; }
  .field label { display:block; font-size: 13px; margin: 0 0 4px; color: #333; }
  input, textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
  }
  textarea{ min-height: 80px; resize: vertical; }
  .actions { display: flex; gap: 8px; justify-content: flex-end; margin-top: 8px; }
  button.action {
    background: #007bff;
    color: white;
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
  }
  button.action.secondary { background: #6c757d; }
</style>
</head>

<body>

<?php require 'Header.php'; ?>
<!-- Main -->
<main class="main">
    <?php require 'Menu.php'; ?>
  <section class="content">
    <div class="floor">
      <h2 onclick="toggleFloor(1)">1st Floor <i class="fa-solid fa-chevron-down"></i></h2>
      <div class="beds" id="floor1"></div>
    </div>
    <div class="floor">
      <h2 onclick="toggleFloor(2)">2nd Floor <i class="fa-solid fa-chevron-down"></i></h2>
      <div class="beds" id="floor2"></div>
    </div>
    <div class="floor">
      <h2 onclick="toggleFloor(3)">3rd Floor <i class="fa-solid fa-chevron-down"></i></h2>
      <div class="beds" id="floor3"></div>
    </div>
  </section>
</main>

<!-- Popup Menu -->
<div id="popupMenu" class="popup-menu"></div>

<!-- Add Patient Modal -->
<div id="addModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('addModal')">&times;</span>
    <h3>Admit New Patient</h3>
    <div class="field"><label>Name:</label><input type="text" id="patientName"></div>
    <div class="field"><label>Age:</label><input type="number" id="patientAge"></div>
    <div class="field"><label>Department:</label><input type="text" id="patientDept"></div>
    <div class="field"><label>Notes:</label><textarea id="patientNotes"></textarea></div>
    <div class="actions">
      <button class="action secondary" onclick="closeModal('addModal')">Cancel</button>
      <button class="action" onclick="confirmAddPatient()">Add</button>
    </div>
  </div>
</div>

<!-- Discharge Modal -->
<div id="dischargeModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('dischargeModal')">&times;</span>
    <h3>Patient Details</h3>
    <pre id="patientInfo"></pre>
    <div class="actions">
      <button class="action secondary" onclick="startTransfer()">Transfer</button>
      <button class="action" onclick="confirmDischarge()">Discharge</button>
    </div>
  </div>
</div>


<script>
const BEDS_PER_FLOOR = 12;

let bedsData = {
  floor1: [
    {id: 1, status: 'available', patient: null},
    {id: 2, status: 'occupied',  patient: {name: 'John Doe', age: 45, dept: 'ICU', notes: 'Critical'}},
    {id: 3, status: 'available', patient: null},
    {id: 4, status: 'occupied',  patient: {name: 'Mary Smith', age: 60, dept: 'Surgery', notes: 'Recovering'}}
  ],
  floor2: [
    {id: 1, status: 'available', patient: null},
    {id: 2, status: 'available', patient: null}
  ],
  floor3: [
    {id: 1, status: 'occupied',  patient: {name: 'Alex Lee', age: 30, dept: 'General', notes: 'Observation'}},
    {id: 2, status: 'available', patient: null}
  ]
};

let selectedBed = null;
let transferMode = false;
let transferFrom = null;

function padBeds() {
  for (const floor of ['floor1','floor2','floor3']) {
    const list = bedsData[floor];
    for (let i = list.length + 1; i <= BEDS_PER_FLOOR; i++) {
      list.push({ id: i, status: 'available', patient: null });
    }
    bedsData[floor] = list.slice(0, BEDS_PER_FLOOR);
  }
}

function renderBeds() {
  padBeds();
  for (let floor in bedsData) {
    let container = document.getElementById(floor);
    container.innerHTML = '';
    bedsData[floor].forEach((bed, index) => {
      let bedDiv = document.createElement('div');
      bedDiv.className = 'bed ' + (bed.status === 'available' ? 'available' : 'occupied');
      bedDiv.innerHTML = `<i class="fa-solid fa-bed icon"></i><div class="label">Bed ${bed.id}</div>`;
      bedDiv.title = bed.status === 'occupied' && bed.patient ? `${bed.patient.name} • ${bed.patient.dept}` : 'Available';
      bedDiv.onclick = (e) => handleBedClick(floor, index, e);
      container.appendChild(bedDiv);
    });
  }
}

function toggleFloor(num) {
  let bedsDiv = document.getElementById('floor' + num);
  bedsDiv.style.display = bedsDiv.style.display === 'grid' ? 'none' : 'grid';
}

function handleBedClick(floor, index, event) {
  let bed = bedsData[floor][index];
  selectedBed = {floor, index};
  if (transferMode && bed.status === 'available') { completeTransfer(); return; }
  if (bed.status === 'available') {
    showPopupMenu(event.pageX, event.pageY);
  } else {
    document.getElementById('patientInfo').innerText =
      `Name: ${bed.patient.name}\nAge: ${bed.patient.age}\nDept: ${bed.patient.dept}\nNotes: ${bed.patient.notes}`;
    openModal('dischargeModal');
  }
}

function showPopupMenu(x, y) {
  let menu = document.getElementById('popupMenu');
  menu.innerHTML = `<button onclick="openModal('addModal'); hidePopupMenu()">Admit Patient</button>
  ${transferMode ? `<button onclick="completeTransfer()">Transfer Patient Here</button>` : ''}`;
  menu.style.left = x + 'px';
  menu.style.top = y + 'px';
  menu.style.display = 'block';
}
function hidePopupMenu() { document.getElementById('popupMenu').style.display = 'none'; }
function openModal(id) { document.getElementById(id).style.display = 'block'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function confirmAddPatient() {
  let name = document.getElementById('patientName').value.trim();
  let age  = document.getElementById('patientAge').value;
  let dept = document.getElementById('patientDept').value.trim();
  let notes= document.getElementById('patientNotes').value.trim();
  if (!name) return alert('Enter a name');
  let bed = bedsData[selectedBed.floor][selectedBed.index];
  bed.status = 'occupied';
  bed.patient = {name, age, dept, notes};
  renderBeds();
  closeModal('addModal');
}

function confirmDischarge() {
  let bed = bedsData[selectedBed.floor][selectedBed.index];
  bed.status = 'available';
  bed.patient = null;
  renderBeds();
  closeModal('dischargeModal');
}

function startTransfer() {
  transferMode = true;
  transferFrom = selectedBed;
  closeModal('dischargeModal');
}

function completeTransfer() {
  let dest = bedsData[selectedBed.floor][selectedBed.index];
  let src  = bedsData[transferFrom.floor][transferFrom.index];
  dest.status = 'occupied';
  dest.patient = src.patient;
  src.status = 'available';
  src.patient = null;
  transferMode = false;
  transferFrom = null;
  renderBeds();
  hidePopupMenu();
}

document.body.addEventListener('click', function(e) {
  if (!e.target.closest('.popup-menu') && !e.target.classList.contains('bed')) {
    hidePopupMenu();
  }
});

renderBeds();
// auto expand 1st floor
document.getElementById('floor1').style.display = 'grid';
</script>
</body>
</html>