import json
import pandas as pd
from textblob import TextBlob
from difflib import SequenceMatcher
import sys
import os

# --- Load Command Line Arguments ---
if len(sys.argv) < 2:
    print(json.dumps({"error": "Usage: python evaluate_results.py <user_answers_json> [reference_dataset.csv]"}))
    sys.exit(1)

user_answers_file = sys.argv[1]
reference_file = sys.argv[2] if len(sys.argv) > 2 else "reference_answers.csv"

# --- Load user answers ---
if not os.path.exists(user_answers_file):
    print(json.dumps({"error": f"User answers file not found: {user_answers_file}"}))
    sys.exit(1)

with open(user_answers_file, 'r') as f:
    user_answers = json.load(f)

# --- Load reference dataset ---
if not os.path.exists(reference_file):
    print(json.dumps({"error": f"Reference dataset not found: {reference_file}"}))
    sys.exit(1)

try:
    df_ref = pd.read_csv(reference_file)
except Exception as e:
    print(json.dumps({"error": f"Failed to load reference dataset: {str(e)}"}))
    sys.exit(1)

# Ensure required columns exist
if "Question" not in df_ref.columns or "Answer" not in df_ref.columns:
    print(json.dumps({"error": "Reference dataset must contain 'Question' and 'Answer' columns"}))
    sys.exit(1)

# Convert reference answers to dictionary
reference_answers = dict(zip(df_ref['Question'], df_ref['Answer']))

# --- Evaluate each answer ---
results = []

for ua in user_answers:
    q = ua['question']
    ans = ua['answer']

    ref = reference_answers.get(q, "")
    
    # Technical similarity score
    similarity = SequenceMatcher(None, ans.lower(), ref.lower()).ratio()
    technical_score = round(similarity * 10, 1)

    # Grammar score
    blob = TextBlob(ans)
    grammar_score = max(0, 10 - len(blob.correct().split()) + len(ans.split()))
    grammar_score = min(grammar_score, 10)

    # Communication score: simple approximation based on length
    comm_score = min(10, len(ans.split()) / 5)

    # Feedback
    feedback = ""
    if technical_score < 5:
        feedback += "Improve technical knowledge. "
    if grammar_score < 7:
        feedback += "Check grammar. "
    if comm_score < 5:
        feedback += "Work on communication. "

    results.append({
        "question": q,
        "user_answer": ans,
        "reference_answer": ref,
        "technical_score": technical_score,
        "grammar_score": grammar_score,
        "communication_score": round(comm_score, 1),
        "feedback": feedback.strip()
    })

# --- Output results as JSON ---
print(json.dumps(results, indent=2))
