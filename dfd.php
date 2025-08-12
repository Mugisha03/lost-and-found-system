<svg viewBox="0 0 900 650" xmlns="http://www.w3.org/2000/svg">
  <!-- Background -->
  <rect width="900" height="650" fill="#ffffff"/>
  
  <!-- Title -->
  <text x="450" y="30" font-family="Arial, sans-serif" font-size="16" font-weight="bold" text-anchor="middle" fill="#000000">
    MKU Lost and Found System - Context Diagram (Level 0 DFD)
  </text>
  
  <!-- Student/User Entity (Left) -->
  <rect x="80" y="280" width="120" height="80" fill="none" stroke="#000000" stroke-width="2"/>
  <text x="140" y="310" font-family="Arial, sans-serif" font-size="14" font-weight="bold" text-anchor="middle" fill="#000000">
    Student/User
  </text>
  <text x="140" y="330" font-family="Arial, sans-serif" font-size="11" text-anchor="middle" fill="#000000">
    External Entity
  </text>
  
  <!-- Admin Entity (Right) -->
  <rect x="700" y="280" width="120" height="80" fill="none" stroke="#000000" stroke-width="2"/>
  <text x="760" y="310" font-family="Arial, sans-serif" font-size="14" font-weight="bold" text-anchor="middle" fill="#000000">
    Admin
  </text>
  <text x="760" y="330" font-family="Arial, sans-serif" font-size="11" text-anchor="middle" fill="#000000">
    External Entity
  </text>
  
  <!-- Central Process (Circle) -->
  <circle cx="450" cy="320" r="80" fill="none" stroke="#000000" stroke-width="2"/>
  <text x="450" y="305" font-family="Arial, sans-serif" font-size="12" font-weight="bold" text-anchor="middle" fill="#000000">
    1.0
  </text>
  <text x="450" y="320" font-family="Arial, sans-serif" font-size="12" font-weight="bold" text-anchor="middle" fill="#000000">
    MKU Lost and Found
  </text>
  <text x="450" y="335" font-family="Arial, sans-serif" font-size="12" font-weight="bold" text-anchor="middle" fill="#000000">
    Management System
  </text>
  
  <!-- Data Flows from Student/User to System -->
  
  <!-- Submit Lost Item Form -->
  <line x1="200" y1="290" x2="370" y2="290" stroke="#000000" stroke-width="1.5" marker-end="url(#arrowhead)"/>
  <text x="285" y="285" font-family="Arial, sans-serif" font-size="10" text-anchor="middle" fill="#000000">
    Submit Lost Item Form
  </text>
  
  <!-- Submit Found Item Form -->
  <line x1="200" y1="310" x2="370" y2="310" stroke="#000000" stroke-width="1.5" marker-end="url(#arrowhead)"/>
  <text x="285" y="305" font-family="Arial, sans-serif" font-size="10" text-anchor="middle" fill="#000000">
    Submit Found Item Form
  </text>
  
  <!-- Submit Claim -->
  <line x1="200" y1="330" x2="370" y2="330" stroke="#000000" stroke-width="1.5" marker-end="url(#arrowhead)"/>
  <text x="285" y="325" font-family="Arial, sans-serif" font-size="10" text-anchor="middle" fill="#000000">
    Submit Claim
  </text>
  
  <!-- Submit Appeal -->
  <line x1="200" y1="350" x2="370" y2="350" stroke="#000000" stroke-width="1.5" marker-end="url(#arrowhead)"/>
  <text x="285" y="345" font-family="Arial, sans-serif" font-size="10" text-anchor="middle" fill="#000000">
    Submit Appeal
  </text>
  
  <!-- Data Flows from System to Student/User -->
  
  <!-- Claim Status/Notification -->
  <line x1="370" y1="270" x2="200" y2="270" stroke="#000000" stroke-width="1.5" marker-end="url(#arrowhead)"/>
  <text x="285" y="265" font-family="Arial, sans-serif" font-size="10" text-anchor="middle" fill="#000000">
    Claim Status/Notification
  </text>
  
  <!-- Claim Decision Notification (via Email) -->
  <line x1="370" y1="370" x2="200" y2="370" stroke="#000000" stroke-width="1.5" marker-end="url(#arrowhead)"/>
  <text x="285" y="365" font-family="Arial, sans-serif" font-size="10" text-anchor="middle" fill="#000000">
    Claim Decision Notification
  </text>
  <text x="285" y="378" font-family="Arial, sans-serif" font-size="9" text-anchor="middle" fill="#000000">
    (Email)
  </text>
  
  <!-- Data Flows from Admin to System -->
  
  <!-- Approve/Reject Claim -->
  <line x1="700" y1="310" x2="530" y2="310" stroke="#000000" stroke-width="1.5" marker-end="url(#arrowhead)"/>
  <text x="615" y="305" font-family="Arial, sans-serif" font-size="10" text-anchor="middle" fill="#000000">
    Approve/Reject Claim
  </text>
  
  <!-- Data Flows from System to Admin -->
  
  <!-- Pending Claims/Reports -->
  <line x1="530" y1="330" x2="700" y2="330" stroke="#000000" stroke-width="1.5" marker-end="url(#arrowhead)"/>
  <text x="615" y="325" font-family="Arial, sans-serif" font-size="10" text-anchor="middle" fill="#000000">
    Pending Claims/Reports
  </text>
  
  <!-- Data Stores (Standard DFD notation) -->
  <text x="450" y="460" font-family="Arial, sans-serif" font-size="12" font-weight="bold" text-anchor="middle" fill="#000000">
    Data Stores (Internal - Not shown in Level 0)
  </text>
  
  <!-- D1 Data Store -->
  <line x1="300" y1="480" x2="350" y2="480" stroke="#000000" stroke-width="2"/>
  <line x1="300" y1="495" x2="350" y2="495" stroke="#000000" stroke-width="2"/>
  <text x="290" y="490" font-family="Arial, sans-serif" font-size="10" text-anchor="end" fill="#000000">D1</text>
  <text x="360" y="490" font-family="Arial, sans-serif" font-size="10" fill="#000000">Found Items Data</text>
  
  <!-- D2 Data Store -->
  <line x1="300" y1="510" x2="350" y2="510" stroke="#000000" stroke-width="2"/>
  <line x1="300" y1="525" x2="350" y2="525" stroke="#000000" stroke-width="2"/>
  <text x="290" y="520" font-family="Arial, sans-serif" font-size="10" text-anchor="end" fill="#000000">D2</text>
  <text x="360" y="520" font-family="Arial, sans-serif" font-size="10" fill="#000000">Lost Items Data</text>
  
  <!-- D3 Data Store -->
  <line x1="500" y1="480" x2="550" y2="480" stroke="#000000" stroke-width="2"/>
  <line x1="500" y1="495" x2="550" y2="495" stroke="#000000" stroke-width="2"/>
  <text x="490" y="490" font-family="Arial, sans-serif" font-size="10" text-anchor="end" fill="#000000">D3</text>
  <text x="560" y="490" font-family="Arial, sans-serif" font-size="10" fill="#000000">User Claims</text>
  
  <!-- D4 Data Store -->
  <line x1="500" y1="510" x2="550" y2="510" stroke="#000000" stroke-width="2"/>
  <line x1="500" y1="525" x2="550" y2="525" stroke="#000000" stroke-width="2"/>
  <text x="490" y="520" font-family="Arial, sans-serif" font-size="10" text-anchor="end" fill="#000000">D4</text>
  <text x="560" y="520" font-family="Arial, sans-serif" font-size="10" fill="#000000">Appeals</text>
  
  <!-- Legend -->
  <rect x="80" y="550" width="300" height="90" fill="none" stroke="#000000" stroke-width="1"/>
  <text x="230" y="570" font-family="Arial, sans-serif" font-size="12" font-weight="bold" text-anchor="middle" fill="#000000">
    DFD Notation Legend
  </text>
  
  <!-- Legend External Entity -->
  <rect x="100" y="580" width="40" height="20" fill="none" stroke="#000000" stroke-width="1"/>
  <text x="150" y="593" font-family="Arial, sans-serif" font-size="10" fill="#000000">External Entity</text>
  
  <!-- Legend Process -->
  <circle cx="115" cy="620" r="12" fill="none" stroke="#000000" stroke-width="1"/>
  <text x="150" y="623" font-family="Arial, sans-serif" font-size="10" fill="#000000">Process</text>
  
  <!-- Legend Data Flow -->
  <line x1="240" y1="590" x2="270" y2="590" stroke="#000000" stroke-width="1" marker-end="url(#arrowhead)"/>
  <text x="280" y="593" font-family="Arial, sans-serif" font-size="10" fill="#000000">Data Flow</text>
  
  <!-- Legend Data Store -->
  <line x1="240" y1="615" x2="270" y2="615" stroke="#000000" stroke-width="2"/>
  <line x1="240" y1="625" x2="270" y2="625" stroke="#000000" stroke-width="2"/>
  <text x="280" y="623" font-family="Arial, sans-serif" font-size="10" fill="#000000">Data Store</text>
  
  <!-- System Boundary (optional dashed line) -->
  <rect x="320" y="200" width="260" height="240" fill="none" stroke="#000000" stroke-width="1" stroke-dasharray="5,5" opacity="0.5"/>
  <text x="340" y="215" font-family="Arial, sans-serif" font-size="9" fill="#666666">System Boundary</text>
  
  <!-- Arrow marker definition -->
  <defs>
    <marker id="arrowhead" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto">
      <polygon points="0 0, 10 3.5, 0 7" fill="#000000"/>
    </marker>
  </defs>
</svg>