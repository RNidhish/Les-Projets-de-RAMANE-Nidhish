import pandas as pd
import os

LIKE_VALUES: dict = {"😒": "0", "❤️": "1", "❤️❤️": "2", "❤️❤️❤️": "3"}
PROPER_CAPS: dict = {"oui": "Oui", "non": "Non"}

# Music genres columns - will be dynamically calculated based on actual columns
OTHER: str = "autre"
SEPARATOR = ";"

# dict for default inputs
# key -> column numbers from the unedited csv
# value -> list of default options
DEFAULT_INPUT: dict = {
    5: [
        "En faisant du sport",
        "En me relaxant",
        "En travaillant",
        "En transport",
        "Ne souhaite pas répondre",
    ],
    8: [
        "Pour me détendre",
        "Pour me concentrer",
        "Pour me motiver",
        "Pour danser / chanter",
        "Pour passer le temps",
        "Ne souhaite pas répondre",
    ],
    11: [
        "Plus d'une fois par jour",
        "Plus d'une fois par semaine",
        "Plus d'une fois par mois",
        "Ne souhaite pas répondre",
    ],
    65: ["CD", "Radio", "Vinyle", "Je ne souhaite pas le préciser"],
    68: [
        "Spotify",
        "Deezer",
        "Youtube music",
        "Apple Music",
        "Je ne souhaite pas le préciser",
    ],
    70: ["Téléphone", "Ordinateur", "Je ne souhaite pas le préciser"],
}

# Define output directory and filename
OUTPUT_DIR = r"C:\Users\nidhi\OneDrive\Documents\sae_but3\Datas\cleaned_datas"
OUTPUT_FILENAME = "clean_user_fr.csv"
OUTPUT_PATH = os.path.join(OUTPUT_DIR, OUTPUT_FILENAME)

def ensure_output_dir():
    """Ensure the output directory exists, create if it doesn't."""
    if not os.path.exists(OUTPUT_DIR):
        os.makedirs(OUTPUT_DIR)
        print(f"Created output directory: {OUTPUT_DIR}")

def find_emoji_columns(df: pd.DataFrame) -> list:
    """
    Dynamically find columns that contain emojis from LIKE_VALUES.
    
    Parameters:
        df: pandas DataFrame
    
    Returns list of column indices containing emoji columns
    """
    emoji_cols = []
    
    for idx, column in enumerate(df.columns):
        # Check if any row in this column contains emojis from LIKE_VALUES
        if df[column].astype(str).str.contains('|'.join(LIKE_VALUES.keys())).any():
            emoji_cols.append(idx)
    
    return emoji_cols


def emoji_to_nb(emoji: str) -> int:
    """
    Parameters :
        - emoji : str -> string containing one of the emoji values in the csv

    Returns int value of the emoji indexed from 0.
    Raises ValueError on wrong input emoji
    """
    # check if the input str is an accepted emoji
    if emoji not in LIKE_VALUES.values():
        raise ValueError(
            f"emoji : str = {emoji}\n Invalid param. Input must be in {LIKE_VALUES.values()}"
        )

    # return the key number associated to the emoji
    for key in LIKE_VALUES:
        if emoji == LIKE_VALUES[key]:
            return key

    # fallback return
    # should never be called unless the csv is corrupted or the row become optional in the Q/A
    return -1


def convert_all_csv_emojis(filename: str) -> pd.DataFrame:
    """
    Parameters :
        - filename : str -> filepath to the raw csv file

    Reads the csv file to replace all like emoji values by int values.
    Returns the modified DataFrame
    """
    df = pd.read_csv(filename)
    
    # Find emoji columns dynamically
    emoji_columns_idx = find_emoji_columns(df)
    
    if not emoji_columns_idx:
        print("Warning: No emoji columns found!")
    else:
        print(f"Found {len(emoji_columns_idx)} emoji columns at indices: {emoji_columns_idx}")
        
        # Get column names from indices
        emoji_column_names = df.columns[emoji_columns_idx].tolist()
        
        # replacing emojis with values
        df[emoji_column_names] = df[emoji_column_names].replace(LIKE_VALUES)

    return df


def add_caps(df: pd.DataFrame) -> pd.DataFrame:
    """
    Parameters :
        - df: pandas DataFrame

    Reads the csv file to replace all oui/non values with Oui/non.
    Returns the modified DataFrame
    """
    # Check if column 25 exists
    if len(df.columns) > 25:
        # Get column name at index 25
        column_name = df.columns[25]
        # replacing values with proper capitalization
        df[column_name] = df[column_name].replace(PROPER_CAPS)
    else:
        print(f"Warning: Column index 25 not found. DataFrame has {len(df.columns)} columns.")

    return df


def rm_empty_cols(df: pd.DataFrame) -> pd.DataFrame:
    """
    Parameters :
        - df: pandas DataFrame

    Removes all empty columns and all columns where every row has the same value.
    Returns the modified DataFrame
    """
    # find empty cols
    empty_cols = df.isna().all()
    # reassign the df with the empty cols as mask
    # ~ operator to adapt to df.isna return format
    df = df.loc[:, ~empty_cols]

    # list of cols where all the values are the same for every row
    irrelevant_cols = [col for col in df.columns if df[col].nunique() == 1]
    df = df.drop(columns=irrelevant_cols)

    return df


def convert_values_to_other(input_val: str, col: int) -> str | float:
    """
    Parameters:
        - input_val : str -> the input field
        - col : int -> the column number where the input is

    Replaces any user inputed value by <OTHER>.
    """
    # check if input is not NaN
    if not pd.isna(input_val):
        input_str = str(input_val)
        # some columns have multiple answers in one field seperated by <SEPARATOR>
        if SEPARATOR in input_str:
            fields = input_str.split(SEPARATOR)
            converted_fields = []
            for field in fields:
                field = field.strip()
                if col in DEFAULT_INPUT and field not in DEFAULT_INPUT[col]:
                    converted_fields.append(OTHER)
                else:
                    converted_fields.append(field)
            return SEPARATOR.join(converted_fields)
        else:
            if col in DEFAULT_INPUT and input_str not in DEFAULT_INPUT[col]:
                return OTHER
            else:
                return input_str
    else:
        return input_val


def cleanup_user_values(df: pd.DataFrame) -> pd.DataFrame:
    """
    Parameters :
        - df: pandas DataFrame

    Replaces all custom user values by <OTHER>.
    Returns the modified DataFrame
    """
    # Only process columns that exist in the DataFrame
    valid_cols = [col for col in DEFAULT_INPUT if col < len(df.columns)]
    
    if len(valid_cols) != len(DEFAULT_INPUT):
        missing = [col for col in DEFAULT_INPUT if col >= len(df.columns)]
        print(f"Warning: Columns {missing} not found in DataFrame. Skipping them.")
    
    # loop over every row
    for row in range(len(df)):
        for col in valid_cols:
            df.iloc[row, col] = convert_values_to_other(df.iloc[row, col], col)

    return df


if __name__ == "__main__":
    filename: str = input("Path to csv file : ")
    
    # Ensure output directory exists
    ensure_output_dir()
    
    # First, read the file to understand its structure
    df_sample = pd.read_csv(filename, nrows=1)
    print(f"File loaded. Number of columns: {len(df_sample.columns)}")
    print(f"Column indices: 0 to {len(df_sample.columns) - 1}")
    
    # Run the cleanup functions in sequence
    print("\nStep 1: Converting emojis...")
    df = convert_all_csv_emojis(filename)
    
    print("\nStep 2: Cleaning user values...")
    df = cleanup_user_values(df)
    
    print("\nStep 3: Removing empty columns...")
    df = rm_empty_cols(df)
    
    print("\nStep 4: Adding proper capitalization...")
    df = add_caps(df)
    
    # Save the final cleaned DataFrame
    df.to_csv(OUTPUT_PATH, index=False)
    print(f"\nCleanup complete! Output saved to: {OUTPUT_PATH}")
    print(f"Final shape: {df.shape[0]} rows, {df.shape[1]} columns")