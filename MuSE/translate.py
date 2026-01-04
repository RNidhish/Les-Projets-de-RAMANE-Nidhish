import csv

# --- Translation dictionaries (your provided ones) ---

translation_dict_question = {
    "By checking this box, you agree to the conditions mentioned above.": "En cochant cette case, vous acceptez les conditions ci-dessus mentionnées.",
    "When do you listen to music?": "À quel moment écoutez-vous de la musique ?",
    "Why do you listen to music?": "Pourquoi écoutez-vous de la musique ?",
    "How frequently do you listen to music?": "À quelle fréquence écoutez-vous de la musique ?",
    "What is the average length of the songs in your playlists?": "Quelle est la durée moyenne des musiques de vos playlists ?",
    "At what time of the day do you listen to music?": "À quel moment de la journée écoutez-vous le plus de musique ?",
    "What genre of music do you listen most? Not all are required [Metal]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Metal]",
    "What genre of music do you listen most? Not all are required [Rock]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Rock]",
    "What genre of music do you listen most? Not all are required [Jazz]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Jazz]",
    "What genre of music do you listen most? Not all are required [Pop]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Pop]",
    "What genre of music do you listen most? Not all are required [Hip-hop]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Hip-hop]",
    "What genre of music do you listen most? Not all are required [Rap]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Rap]",
    "What genre of music do you listen most? Not all are required [Classique]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Classique]",
    "What genre of music do you listen most? Not all are required [Electro]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Electro]",
    "What genre of music do you listen most? Not all are required [Other genre]": "Quels genres de musique écoutez-vous le plus souvent ? (Cela n'est pas nécessaire pour tous)  [Autres styles]",
    'If you selected "Other genre", what is your genre?': 'Si vous avez coché "autres styles" quel est votre genre musical préféré ?',
    'If you selected "Other genre"': 'Si vous avez coché "autres styles"',
    "what is your genre?": "quel est votre genre musical préféré ?",
    "What is the importance of lyrics for you?": "Quelle importance accordez-vous à la langue des paroles ?",
    "Is music important in your life?": "La musique occupe-t-elle une place importante dans votre vie ?",
    "Do you like to discover new arists?": "Aimez-vous découvrir de nouveaux artistes ?",
    "Have you ever created your own playlists?": "Avez-vous déjà créé vos propres playlists ?",
    "Do you listen on loop your favorites?": "Écoutez-vous souvent vos chansons préférées en boucle ?",
    "Does your mood gets influenced by music?": "La musique influence-t-elle votre humeur ?",
    "Do you listen to music in a language other than your native one?": "Écoutez-vous des chansons dans une langue autre que votre langue maternelle ?",
    "Do you listen to music on a streaming platform?": "Est-ce que vous écoutez de la musique sur une plateforme ?",
    "On what do you listen music on most often?": "📀 Sur quel support écoutez-vous le plus souvent de la musique ?",
    "Which platforms do you most regularly use?": "Lesquelles utilisez-vous le plus souvent ?",
    "What do you use to listen to music?": "Par quel moyen écoutez-vous principalement de la musique ?",
    "Do you wish to continue?": "Voulez-vous continuer",
    "Gender": "🚹🚺 Genre",
    "What is your age?": "🧓 Dans quelle tranche d’âge vous situez-vous ?",
    "Situation ?": "Situation ?"
}

translation_dict_answer = {
	"I do not wish to answer": "Ne souhaite pas répondre",
	"Yes": "Oui",
	"No": "Non",
	"To relax": "Pour me détendre",
	"To focus": "Pour me concentrer",
	"To motivatee myself": "Pour me motiver",
	"To dance / sing": "Pour danser / chanter",
	"To pass time": "Pour passer le temps",
	"More than once a day": "Plus d'une fois par jour",
	"More than once a week": "Plus d'une fois par semaine",
	"More than once a month": "Plus d'une fois par mois",
	"Less than 2 minutes": "Moins de 2 minute",
	"Between 2 and 4 minutes": "Entre 2 et 4 minutes",
	"More than 4 minutes": "Plus de 4 minutes",
	"Phone": "Téléphone",
	"Computer": "Ordinateur",
	"Male": "Homme",
	"Female": "Femme",
	"Non binary": "Non-binaire",
	"20 or less": "20 ans ou -",
	"21 - 35": "21 - 35 ans",
	"36 - 50": "36 - 50",
	"51 or more": "51 ou +",
    "I like the lyrics": "J'aime comprendre les paroles",
    "I prefer the music": "Je préfère la musique",
    "Both? Both? Both. Both is good.": "Les deux",
    "Morning": "Matin",
    "Afternoon": "Après-midi",
    "Evening": "Soir",
    "Night": "Nuit",
    "Doing sports": "En faisant du sport",
    "Relaxing": "En me relaxant",
    "Working": "En travaillant",
    "Going out": "En transport",
    "Student": "Étudiant(e)",
    "Searching for a job": "En recherche d’emploi",
    "Employed": "Salarié(e) / Indépendant(e) / Auto-entrepreneur",
    "Retired": "Retraité(e)",
}


# --- CSV utility functions ---

def load_csvs(file1_path, file2_path):
    dataFR, dataEN = [], []

    try:
        with open(file1_path, 'r', newline='') as csvfile1:
            reader1 = csv.reader(csvfile1)
            for row in reader1:
                dataFR.append(row)
        print(f"Loaded {len(dataFR)} rows from {file1_path}")
    except FileNotFoundError:
        print(f"Error: {file1_path} not found.")
        return None, None

    try:
        with open(file2_path, 'r', newline='') as csvfile2:
            reader2 = csv.reader(csvfile2)
            for row in reader2:
                dataEN.append(row)
            dataEN.pop(0)
        print(f"Loaded {len(dataEN)} rows from {file2_path}")
    except FileNotFoundError:
        print(f"Error: {file2_path} not found.")
        return None, None

    return dataFR, dataEN

def ensure_trailing_newline(file_path):
    """
    Ensures the CSV file ends with a newline before appending new rows.
    Prevents merged lines when the last line has no trailing newline.
    """
    try:
        with open(file_path, 'rb+') as f:
            f.seek(0, 2)  # Go to end of file
            if f.tell() == 0:
                return  # Empty file
            f.seek(-1, 2)
            last_char = f.read(1)
            if last_char != b'\n':
                f.write(b'\n')
                print(f"Added missing newline at end of {file_path}")
    except FileNotFoundError:
        print(f"Error: {file_path} not found.")
    except Exception as e:
        print(f"Error ensuring newline for {file_path}: {e}")

def append_to_csv1(file1_path, data_to_append):
    try:
        with open(file1_path, 'a', newline='') as csvfile1:
            writer = csv.writer(csvfile1)
            writer.writerow(data_to_append)
        print(f"Successfully appended '{data_to_append}' to {file1_path}")
    except FileNotFoundError:
        print(f"Error: {file1_path} not found. Cannot append data.")
    except Exception as e:
        print(f"Error appending data to {file1_path}: {e}")

def extract_unique_answers(csv_fr_path):
    """
    Reads the French CSV and prints all unique answers (ignores duplicates).
    Returns a sorted list of unique answers found.
    """
    unique_answers = set()

    try:
        with open(csv_fr_path, 'r', newline='') as csvfile:
            reader = csv.reader(csvfile)
            for row in reader:
                for cell in row:
                    # Split cells that may contain multiple comma-separated answers
                    parts = [p.strip() for p in cell.split(",") if p.strip()]
                    for part in parts:
                        unique_answers.add(part)
    except FileNotFoundError:
        print(f"Error: {csv_fr_path} not found.")
        return []
    except Exception as e:
        print(f"Error reading {csv_fr_path}: {e}")
        return []

    print("\n--- Unique Answers Found ---")
    for ans in sorted(unique_answers):
        print(ans)

    return sorted(unique_answers)

# --- Translation logic ---

def translate_row(row, q_dict, a_dict):
    """
    Translate a CSV row (list) from English to French using provided dictionaries.
    Handles comma-separated items within a cell.
    """
    translated_row = []
    for cell in row:
        # If the cell contains multiple items separated by commas
        if "," in cell:
            parts = [p.strip() for p in cell.split(",")]
            translated_parts = []
            for part in parts:
                if part in q_dict:
                    translated_parts.append(q_dict[part])
                elif part in a_dict:
                    translated_parts.append(a_dict[part])
                else:
                    translated_parts.append(part)
            translated_multicell = ", ".join(translated_parts)
            translated_row.append(translated_multicell)
        else:
            # Single item translation
            if cell in q_dict:
                print(q_dict[cell])
                translated_row.append(q_dict[cell])
            elif cell in a_dict:
                print(a_dict[cell])
                translated_row.append(a_dict[cell])
            else:
                translated_row.append(cell)
    return translated_row



def translate_csv(dataEN, q_dict, a_dict):
    """Translate all rows in English CSV using dictionaries."""
    translated_data = []
    for row in dataEN:
        translated_row = translate_row(row, q_dict, a_dict)
        translated_data.append(translated_row)
    return translated_data


# --- Main script ---

def main():
    print("French csv path (output): ")
    csv_fr_name = input()
    print("English csv path: ")
    csv_en_name = input()

    print("--- Starting CSV Operations ---")

    # Load CSVs
    data_from_csv_fr, data_from_csv_en = load_csvs(csv_fr_name, csv_en_name)
    if data_from_csv_fr is None or data_from_csv_en is None:
        print("Exiting due to file loading errors.")
        return

    # Translate English data
    translated_data = translate_csv(data_from_csv_en, translation_dict_question, translation_dict_answer)
    translated_data

    print("\n--- Translated English CSV Preview ---")
    # for row in translated_data:  # Print first 10 rows for verification
    #     print(row)

    # --- Merge ---
    ensure_trailing_newline(csv_fr_name)
    for row in translated_data:
        append_to_csv1(csv_fr_name, row)
    print(f"\nMerged translated English CSV into {csv_fr_name}")

    # print("\n--- Extracting unique answers from French CSV ---")
    # extract_unique_answers(csv_fr_name)

    print("\n--- CSV Operations Finished ---")


if __name__ == "__main__":
    main()
