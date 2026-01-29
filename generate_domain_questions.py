import sys
import json
import pandas as pd
import os

# --- Check command-line arguments ---
if len(sys.argv) < 3:
    print(json.dumps({"error": "Usage: python generate_domain_questions.py <dataset_path> <domain>"}))
    sys.exit(1)

dataset_path = sys.argv[1]
domain = sys.argv[2].lower()  # domain sent from PHP

# --- Load Dataset ---
if not os.path.exists(dataset_path):
    print(json.dumps({"error": f"Dataset not found: {dataset_path}"}))
    sys.exit(1)

try:
    df = pd.read_csv(dataset_path)
except Exception as e:
    print(json.dumps({"error": f"Failed to read dataset: {str(e)}"}))
    sys.exit(1)

# --- Check required columns ---
if "Domain" not in df.columns or "Generated Question" not in df.columns:
    print(json.dumps({"error": "Dataset must have 'Domain' and 'Generated Question' columns"}))
    sys.exit(1)

# --- Filter questions based on selected domain ---
filtered_df = df[df["Domain"].str.lower() == domain]

questions = filtered_df["Generated Question"].tolist()

# If no questions matched, return top 5 questions as fallback
if len(questions) == 0:
    questions = df["Generated Question"].head(5).tolist()

# --- Output as JSON ---
print(json.dumps(questions))
