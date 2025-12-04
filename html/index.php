<!DOCTYPE html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <link
       rel="stylesheet"
       href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css"
    >
    <style>
  .page-container {
    display: flex;
    gap: 2rem; /* optional spacing between sidebar and form */
  }

  .sidebar {
    width: 200px;
    background-color: dark-gray;
    padding: 1rem;
    border-right: 1px solid #ccc;
  }

  .form-container {
    flex: 1;
    padding: 1rem;
  }
  .center{
    text-align: center;
  }
  .company{
    padding: 10px;
  }
.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
span.disable-links {
    pointer-events: none;
}
</style>

    <title>DRG Calculator</title>
</head>
<body>

<nav class="company">
  <ul>
    <li><strong>Maitake Consulting</strong></li>
  </ul>
  <ul>
    <li><a target="_blank" href="https://maitake.ai">About</a></li>
    <li><a href="#" id="openTechModal">Technology</a></li>
<dialog id="techModal">
  <article>
    <header class="modal-header">
      <p><strong>Site Technology</strong></p>
            <button id="closeModal" aria-label="Close">&times;</button>
    </header>
    <p>
            The predictive model was created with Scikit-Learn's K-Nearest Neighbors algorithm.<br><br>
            The model API is built with Flask and hosted locally. It can communicate with anything that can create an HTTP request, including cURL at the command line. It serves the model and handles requests. See Help.<br><br>
            The front-end is built with HTML, CSS, PHP, and JavaScript. It uses the Pico CSS framework for styling and layout.<br><br>
     </p>
        </article>
      </dialog>
    </li>
    <li><a target="_blank" href="https://www.cms.gov/data-research/statistics-trends-and-reports/basic-stand-alone-medicare-claims-public-use-files/bsa-inpatient-claims-puf">Medicare</a></li>
  </ul>
</nav>
  <h2 class="center">DRG Calculator</h2>
<hr>
<div class="page-container">
  <div class="sidebar">
        <!-- Optional content for the left column -->
      <p>Application Controls</p>
      <hr>
      <a href="config.html">Config</a><br>

<a href="#" id="openHelpModal">Help</a><br>
<dialog id="HelpModal">
  <article>
    <header class="modal-header">
      <p><strong>Site Operation</strong></p>
            <button id="closeHelpModal" aria-label="Close">&times;</button>
    </header>
    <p>
Start conda environement<sup>1</sup></h4>
<pre>conda activate hhs-puf</pre>
<br>
Starting API (on port 9999, for example)<sup>2</sup>
<pre>python main.py 9999 &; sleep 2</pre>
<br>
POST method - predict DRG code using trained model
<pre>curl -d '[{"BENE_SEX_IDENT_CD": 2, "BENE_AGE_CAT_CD": 4, "IP_CLM_ICD9_PRCDR_CD": "31", "IP_CLM_DAYS_CD": 4, "IP_DRG_QUINT_PMT_AVG": 86240.00, "IP_DRG_QUINT_PMT_CD": 4},{"BENE_SEX_IDENT_CD": 1, "BENE_AGE_CAT_CD": 3, "IP_CLM_ICD9_PRCDR_CD": -1, "IP_CLM_DAYS_CD": 2, "IP_DRG_QUINT_PMT_AVG": 5234.00, "IP_DRG_QUINT_PMT_CD": 3}]' -H "Content-Type: application/json" -X POST http://localhost:9999/predict</pre></li>
<br>
GET method - delete an existing trained model
<pre>curl -X GET http://localhost:9999/wipe</pre>
<br>
GET method - train or re-train model
<pre>curl -X GET http://localhost:9999/train</pre>
<br>
kill runing API
<pre>for i in $(ps -elf | grep "python main.py 9999" | grep -v grep | cut -d " " -f 4); do<br>
&nbsp;&nbsp;&nbsp;&nbsp;kill -9 $i<br>
done</pre>
1. See the <a href="config.html">Config</a> link for more information<br>
2. You can change this to any available port.<br>
          </p>
        </article>
      </dialog>

      <span class="disable-links"><a href="#">Logout</a></span><br>
      Theme<br>
<input type="radio" id="dark" name="theme" value="dark">
<label for="dark">Dark</label><br>

<input type="radio" id="light" name="theme" value="light">
<label for="light">Light</label><br>

<script>
  const html = document.documentElement;
  const darkRadio = document.getElementById("dark");
  const lightRadio = document.getElementById("light");

  // Detect system theme and set radio button + theme
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  if (prefersDark) {
    darkRadio.checked = true;
    html.setAttribute("data-theme", "dark");
  } else {
    lightRadio.checked = true;
    html.setAttribute("data-theme", "light");
  }

  // Add event listeners to radios for dynamic switching
  document.querySelectorAll('input[name="theme"]').forEach(radio => {
    radio.addEventListener("change", (e) => {
      const selectedTheme = e.target.value;
      html.setAttribute("data-theme", selectedTheme);
    });
  });
</script>
  </div>
  <div class="form-container">  
  <form>
  <fieldset>
    <label>
      Patient Age 
      <select
        id="patient-age" name="patient-age">
         <option value=1>Under 65</option>
         <option value=2>65 - 69</option>
         <option value=3>70 - 74</option>
         <option value=4>75 - 79</option>
         <option value=5>80 - 84</option>
         <option value=6>85 and Over</option>
      </select>
      <small id="age-helper">
       Enter the patient's age on the date of hospital stay.
      </small>
    </label>
    <label>
      Gender
      <select name="gender" id="gender">
         <option value=1>Male</option>
         <option value=2>Female</option>
      </select>
      <small id="sex-helper">
       Enter the patient's sex.
      </small>
    </label>
      <label>
      Procedure Code
      <select name="procedure" id="procedure">
<option value=00>00 - UNKNOWN                 </option>                                
<option value=01>01 - SURGICAL PROCEDURES     </option>                                
<option value=02>02 - OTHER SKULL/BRAIN OPS   </option>                                
<option value=03>03 - SPINAL CORD & CANAL OPS </option>                                
<option value=04>04 - CRAN & PERIPH NERVE OPS </option>                                
<option value=06>06 - THYROID/PARATHYROID OPS </option>                                
<option value=07>07 - OTH ENDOCRINE GLND OPS  </option>                                
<option value=08>08 - EYELID OPERATIONS       </option>                                
<option value=13>13 - OPERATIONS ON LENS      </option>                                
<option value=14>14 - POSTERIOR SEGMENT OPS   </option>                                
<option value=16>16 - ORBIT/EYEBALL OPS       </option>                                
<option value=17>17 - INFUSION OF VASOPRESSOR </option>                                
<option value=21>21 - OTHER SKULL/BRAIN OPS   </option>                                
<option value=23>23 - TOOTH REMOVAL & RESTORAT</option>                                
<option value=25>25 - IVUS RENAL VESSELS      </option>                                
<option value=26>26 - SALIVARY GLAND OPERATION</option>                                
<option value=27>27 - OTHER MOUTH & FACE OPS  </option>                                
<option value=28>28 - TONSIL & ADENOID OPS    </option>                                
<option value=29>29 - OPERATIONS ON PHARYNX   </option>                                
<option value=30>30 - EXCISION OF LARYNX      </option>                                
<option value=31>31 - LARYNX TRACHEA OPS NEC  </option>                                
<option value=32>32 - LUNG & BRONCHUS EXCISION</option>                                
<option value=33>33 - OTHER BRONCHIAL/LUNG OPS</option>                                
<option value=34>34 - THORAX OPS EXCEPT LUNG  </option>                                
<option value=35>35 - HEART VALVES & SEPTA OPS</option>                                
<option value=36>36 - OPS ON HEART VESSELS    </option>                                
<option value=37>37 - OTHER HEART/PERICARD OPS</option>                                
<option value=38>38 - VESSEL INC/EXCIS/OCCLUS </option>                                
<option value=39>39 - OTHER OPS ON VESSELS    </option>                                
<option value=40>40 - LYMPHATIC SYSTEM OPS    </option>                                
<option value=41>41 - BONE MARROW & SPLEEN OPS</option>                                
<option value=42>42 - OPERATIONS ON ESOPHAGUS </option>                                
<option value=43>43 - GASTRIC INCISION/EXCIS  </option>                                
<option value=44>44 - OTHER GASTRIC OPERATIONS</option>                                
<option value=45>45 - OTHER DIGESTIVE OPS     </option>                                
<option value=46>46 - OTHER INTESTINAL OPS    </option>                                
<option value=47>47 - OPERATIONS ON APPENDIX  </option>                                
<option value=48>48 - RECTAL & PERIRECTAL OPS </option>                                
<option value=49>49 - OPERATIONS ON ANUS      </option>                                
<option value=50>50 - OPERATIONS ON LIVER     </option>                                
<option value=51>51 - BILIARY TRACT OPERATION </option>                                
<option value=52>52 - OPERATIONS ON PANCREAS  </option>                                
<option value=53>53 - REPAIR OF HERNIA        </option>                                
<option value=54>54 - OTHER ABDOMEN REGION OPS</option>                                
<option value=55>55 - OPERATIONS ON KIDNEY    </option>                                
<option value=56>56 - OPERATIONS ON URETER    </option>                                
<option value=57>57 - URINARY BLADDER OPS     </option>                                
<option value=58>58 - OPERATIONS ON URETHRA   </option>                                
<option value=59>59 - OTHER URINARY TRACT OPS </option>                                
<option value=60>60 - PROSTATE & SEMIN VES OPS</option>                                
<option value=61>61 - SCROTUM & TUNICA VAG OPS</option>                                
<option value=62>62 - OPERATIONS ON TESTES    </option>                                
<option value=64>64 - OPERATIONS ON PENIS     </option>                                
<option value=65>65 - OPERATIONS ON OVARY     </option>                                
<option value=66>66 - FALLOPIAN TUBE OPERATION</option>                                
<option value=67>67 - OPERATIONS ON CERVIX    </option>                                
<option value=68>68 - OTHER UTERINE INCIS/EXC </option>                                
<option value=69>69 - OTHER UTERUS/SUPPORT OPS</option>                                
<option value=70>70 - VAGINA & CUL-DE-SAC OPS </option>                                
<option value=71>71 - VULVAR & PERINEAL OPS   </option>                                
<option value=72>72 - FORCEP/VAC/BREECH DELIV </option>                                
<option value=73>73 - ASSIST/INDUCE DELIV NEC </option>                                
<option value=74>74 - C-SECTION/REMOVAL FETUS </option>                                
<option value=75>75 - OTHER OBSTETRIC OPS     </option>                                
<option value=76>76 - FACIAL BONE & JOINT OPS </option>                                
<option value=77>77 - INCIS/EXCIS/DIV BONE NEC</option>                                
<option value=78>78 - OTH BONE OPS EXCPT FACE </option>                                
<option value=79>79 - REDUCTION FX/DISLOCATION</option>                                
<option value=80>80 - OTH BONE OPS EXCPT FACE </option>                                
<option value=81>81 - JOINT REPAIR            </option>                                
<option value=82>82 - HAND MUSCL/TEND/FASC OPS</option>                                
<option value=83>83 - OTHER MUS/TEN/FAS/BUR OP</option>                                
<option value=84>84 - OTHER MUSCULOSKELET PROC</option>                                
<option value=85>85 - OPERATIONS ON THE BREAST</option>                                
<option value=86>86 - SKIN & SUBQ OPERATIONS  </option>                                
<option value=87>87 - DIAGNOSTIC RADIOLOGY    </option>                                
<option value=88>88 - OTHER DX RADIOLOGY      </option>                                
<option value=89>89 - INTERVIEW/CONSULT/EXAM  </option>                                
<option value=92>92 - NUCLEAR MEDICINE        </option>                                
<option value=93>93 - PT, REHAB & RELATED PROC</option>                                
<option value=94>94 - PSYCHE RELATED PROCEDURE</option>                                
<option value=96>96 - NON-OP INTUBAT & IRRIGAT</option>                                
<option value=97>97 - REPLACE & REMOV DEVICES </option>                                
<option value=98>98 - NON-OP FB/STONE REMOVAL </option>                                
<option value=99>99 - OTHER NONOPERATIVE PROC </option>   
      </select>
      <small id="procedure-helper">
       Enter the primary ICD9 procedure code from box 76.
      </small>
    </label>
      <label>
      Lenght of Stay 
      <select
        name="los"
        id="los"
      >
         <option value=1>1 Day</option>
         <option value=2>2 - 4 Days</option>
         <option value=3>5 - 7 Days</option>
         <option value=4>8 or more Days</option>
</select>
      <small id="los-helper">
       Enter the length of hospital stay as a number of days.
      </small>
    </label>
      <label>
      Payment 
      <input
        id="payment" name="payment" type="number" step="0.1"
      />
      <small id="payment-helper">
       Enter the amount Medicare paid.
      </small>
    </label>
            <label>
      Calculated DRG 
  <input id="drg-holder" readonly></input>
</label>
  </fieldset>

  <button type="button" onclick="get_drg()">Submit</button><input type="reset">
</form>
</div>
</div>




<script>
  const modal = document.getElementById("techModal");
  const techLink = document.getElementById("openTechModal");
  const closeBtn = document.getElementById("closeModal");


  techLink.addEventListener("click", (e) => {
    e.preventDefault();
    modal.showModal();
  });

  closeBtn.addEventListener("click", () => {
    modal.close();
  });

  const helpModal = document.getElementById("HelpModal");
  const helpLink = document.getElementById("openHelpModal");
  const closeHelpBtn = document.getElementById("closeHelpModal");


  helpLink.addEventListener("click", (e) => {
    e.preventDefault();
    helpModal.showModal();
  });

  closeHelpBtn.addEventListener("click", () => {
    helpModal.close();
  });



function get_drg(p1, p2) {
var sex = parseInt(document.getElementById("gender").value, 10);
var age = parseInt(document.getElementById("patient-age").value, 10);
var procedure = parseInt(document.getElementById("procedure").value, 10);
var los = parseInt(document.getElementById("los").value, 10);
var payment = parseFloat(document.getElementById("payment").value);

  fetch("http://192.168.1.175:9999/predict", {
  method: "POST",
  headers: {
    "Content-Type": "application/json"
  },
  body: JSON.stringify([
    {
      "BENE_SEX_IDENT_CD": sex,
      "BENE_AGE_CAT_CD": age,
      "IP_CLM_ICD9_PRCDR_CD": procedure,
      "IP_CLM_DAYS_CD": los,
      "IP_DRG_QUINT_PMT_AVG": payment,
      "IP_DRG_QUINT_PMT_CD": 4
    }
  ])
})
  .then(res => res.json())
  .then(data => {
  const resultDiv = document.getElementById("drg-result");
  const prediction = Array.isArray(data.prediction) ? data.prediction[0] : data.prediction;
  document.getElementById("drg-holder").value = String(prediction);

  })
  .catch(err => console.error(err));
}

</script>
</body>
</html>
