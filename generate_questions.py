import sys
import json
import pandas as pd
import os

try:
    from PyPDF2 import PdfReader
    import docx
except ImportError as e:
    print(json.dumps({"error": f"Missing library: {str(e)}"}))
    sys.exit(1)

# --- Read Command Line Arguments ---
if len(sys.argv) < 3:
    print(json.dumps({"error": "Usage: python generate_questions.py <dataset_path> <resume_path>"}))
    sys.exit(1)

dataset_path = sys.argv[1]
resume_path = sys.argv[2]

# --- Step 1: Load Dataset ---
if not os.path.exists(dataset_path):
    print(json.dumps({"error": f"Dataset not found: {dataset_path}"}))
    sys.exit(1)

try:
    df = pd.read_csv(dataset_path)
except Exception as e:
    print(json.dumps({"error": f"Failed to load dataset: {str(e)}"}))
    sys.exit(1)

if "Skill" not in df.columns or "Generated Question" not in df.columns:
    print(json.dumps({"error": "Dataset must contain 'Skill' and 'Generated Question' columns"}))
    sys.exit(1)

# --- Step 2: Extract Resume Text ---
resume_text = ""
if not os.path.exists(resume_path):
    print(json.dumps({"error": f"Resume not found: {resume_path}"}))
    sys.exit(1)

try:
    ext = os.path.splitext(resume_path)[1].lower()
    if ext == ".pdf":
        reader = PdfReader(resume_path)
        for page in reader.pages:
            resume_text += page.extract_text() + " "
    elif ext == ".docx":
        doc = docx.Document(resume_path)
        for para in doc.paragraphs:
            resume_text += para.text + " "
    elif ext == ".txt":
        with open(resume_path, "r", encoding="utf-8", errors="ignore") as f:
            resume_text = f.read()
    else:
        print(json.dumps({"error": "Unsupported resume format. Please upload PDF, DOCX, or TXT"}))
        sys.exit(1)
except Exception as e:
    print(json.dumps({"error": f"Failed to read resume: {str(e)}"}))
    sys.exit(1)

resume_text = resume_text.lower()

# --- Step 3: Filter Questions Based on Resume Skills ---
matched_questions = []

for _, row in df.iterrows():
    skill = str(row["Skill"]).lower()
    question = str(row["Generated Question"])
    if skill in resume_text:
        matched_questions.append(question)

# If no match found, take top 5
if len(matched_questions) == 0:
    matched_questions = df["Generated Question"].head(5).tolist()

# --- Step 4: Output Questions as JSON ---
print(json.dumps(matched_questions))
