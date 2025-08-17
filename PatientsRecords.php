
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="OurDesign.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <title>Medify</title>
</head>
<body>
    <?php require 'Header.php'; ?>
    <main>
        <?php require 'Menu.php'; ?>

        <section class="content-area">
            <div class="people-view" id="peopleView">
                <div class="controls">
                    <h3>DOCUMENTS</h3>
                    <input type="text" placeholder="Search patients...">
                </div>
                <div class="controls">
                    <select>
                        <option>All Patients</option>
                        <option>Active Cases</option>
                        <option>Recovered</option>
                        <option>Regular Checkups</option>
                    </select>
                </div>

                <div class="folder-container">
                    <div class="folder">Patient Records</div>
                    <div class="folder">Medical History</div>
                    <div class="folder">Imaging & Scans</div>
                    <div class="folder">Consultation Notes</div>
                </div>
                <div class="folder-container">
                    <div class="folder">Discharge Summaries</div>
                    <div class="folder">Laboratory Results</div>
                    <div class="folder">Prescriptions</div>
                    <div class="folder">Treatment Plans</div>
                </div>

                <div class="people-grid" id="peopleGrid">
                    <div class="person-card" 
                         data-id="pat-1001" 
                         data-name="Thomas teechut"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A"
                         data-condition="Stage III Breast Cancer"
                         data-treatment="Chemotherapy (Paclitaxel)"
                         data-history="Diagnosed 2022-03-15, currently undergoing treatment. Responding well to therapy with reduced tumor size. Last chemo session - 2023-06-10. Next appointment - 2023-07-08."
                         data-notes="Patient shows positive attitude. Experiencing mild side effects (nausea, fatigue). Recommended dietary adjustments.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Thomas teechut</h3>
                                <p>45 yrs | Male | O+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>
                    
                    <div class="person-card" 
                         data-id="pat-1002" 
                         data-name="Maria Lopez"
                         data-age="45"
                         data-gender="Female"
                         data-blood="B+"
                         data-condition="Diabetes Mellitus"
                         data-treatment="Metformin 500mg twice daily, lifestyle modifications"
                         data-history="Diagnosed in 2020, HbA1c improving steadily. Last check-up - 2023-07-01."
                         data-notes="Patient compliant with medication. Advised regular blood sugar monitoring and physical activity.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Maria Lopez</h3>
                                <p>45 yrs | Female | B+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>
                    
                    <div class="person-card" 
                         data-id="pat-1003" 
                         data-name="David Kim"
                         data-age="32"
                         data-gender="Male"
                         data-blood="O-"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>David Kim</h3>
                                <p>31 yrs | Male | O-</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div> 
                    
                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>
                    
                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>  

                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>  

                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>  

                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>  

                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>  

                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>  

                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>  

                    <div class="person-card" 
                         data-id="pat-1004" 
                         data-name="Dummy"
                         data-age="20"
                         data-gender="Male"
                         data-blood="A+"
                         data-condition="Hypertension"
                         data-treatment="Lisinopril 10mg daily"
                         data-history="New diagnosis. Blood pressure under moderate control."
                         data-notes="Counseled about salt restriction and stress management.">
                    <div class="people-item">
                        <img src="Accoungt.jpg" alt="Jether">
                    </div>
                        <div class="people-box">
                            <div class="people-item">
                                <h3>Dummy</h3>
                                <p>20 yrs | Male | A+</p>
                            </div>   
                            <div>
                                <button class="infoButton">info</button>
                            </div>
                         </div>    
                    </div>  
                    
                </div>
            </div>
        </section>

        <aside class="profile-panel" id="profilePanel">
            <div class="profile-header hidden" id="profileHeader">
                <img id="patientImage" src="" alt="Patient photo">
                <div class="profile-info">
                    <h2 id="patientName"></h2>
                    <p id="patientDetails"></p>
                </div>
            </div>

            <div class="medical-history hidden" id="medicalHistory">
                <div class="history-item">
                    <h3>Diagnosis</h3>
                    <p id="diagnosisInfo"></p>
                    <p class="date" id="diagnosisDate"></p>
                </div>

                <div class="history-item">
                    <h3>Current Treatment</h3>
                    <p id="treatmentInfo"></p>
                </div>

                <div class="history-item">
                    <h3>Medical History</h3>
                    <p id="historyInfo"></p>
                </div>

                <div class="history-item">
                    <h3>Doctor's Notes</h3>
                    <p id="notesInfo"></p>
                </div>
            </div>

            <div id="emptyState">
                <h2>Patient Information</h2>
                <p>Select a patient from the list to view their medical history and treatment details.</p>
            </div>
        </aside>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const peopleView = document.getElementById('peopleView');
            const profilePanel = document.getElementById('profilePanel');
            const profileHeader = document.getElementById('profileHeader');
            const medicalHistory = document.getElementById('medicalHistory');
            const emptyState = document.getElementById('emptyState');
            
            const patientImage = document.getElementById('patientImage');
            const patientName = document.getElementById('patientName');
            const patientDetails = document.getElementById('patientDetails');
            const diagnosisInfo = document.getElementById('diagnosisInfo');
            const diagnosisDate = document.getElementById('diagnosisDate');
            const treatmentInfo = document.getElementById('treatmentInfo');
            const historyInfo = document.getElementById('historyInfo');
            const notesInfo = document.getElementById('notesInfo');

            const infoButtons = document.querySelectorAll('.infoButton');

            infoButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const card = this.closest('.person-card');
                    
                    // Update profile header
                    patientImage.src = card.querySelector('img').src;
                    patientName.textContent = card.dataset.name;
                    patientDetails.textContent = `${card.dataset.age} years | ${card.dataset.gender} | ${card.dataset.blood}`;
                    
                    // Update medical history
                    diagnosisInfo.textContent = card.dataset.condition;
                    diagnosisDate.textContent = card.dataset.history.split(',')[0].replace('Diagnosed ', '');
                    treatmentInfo.textContent = card.dataset.treatment;
                    historyInfo.textContent = card.dataset.history;
                    notesInfo.textContent = card.dataset.notes;
                    
                    // Show profile details and hide empty state
                    profileHeader.classList.remove('hidden');
                    medicalHistory.classList.remove('hidden');
                    emptyState.classList.add('hidden');
                });
            });
        });
    </script>
</body>
</html>
