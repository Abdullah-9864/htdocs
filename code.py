def controlIrrigation(moistureLevel, threshold):
    if moistureLevel < threshold:
        print(f"Moisture Level: {moistureLevel} → Motor ON: Watering plants")
    else:
        print(f"Moisture Level: {moistureLevel} → Motor OFF: Sufficient moisture")

controlIrrigation(13,40)