import pptx

prs = pptx.Presentation('/opt/zakat/ml_engine/mid_defense_original.pptx')

# Slide 19 is Result Analysis table
slide19 = prs.slides[18]
for shape in slide19.shapes:
    if shape.has_table:
        table = shape.table
        print(f"Table found! Rows: {len(table.rows)}, Cols: {len(table.columns)}")
        for r_idx, row in enumerate(table.rows):
            cells = [c.text.strip().replace('\n', ' ') for c in row.cells]
            print(f"Row {r_idx}: {cells}")

# Slide 6 is Related Work table
slide6 = prs.slides[5]
for shape in slide6.shapes:
    if shape.has_table:
        table = shape.table
        print(f"\nSlide 6 Table found! Rows: {len(table.rows)}, Cols: {len(table.columns)}")
        for r_idx, row in enumerate(table.rows):
            cells = [c.text.strip().replace('\n', ' ') for c in row.cells]
            print(f"Row {r_idx}: {cells}")
