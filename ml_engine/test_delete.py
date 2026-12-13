import pptx

prs = pptx.Presentation('/opt/zakat/ml_engine/mid_defense_original.pptx')
print(f"Initial slides: {len(prs.slides)}")

# Test deleting slide index 5 (Related work CZM table)
sld_id = prs.slides._sldIdLst[5]
prs.slides._sldIdLst.remove(sld_id)
print(f"After delete: {len(prs.slides)}")

prs.save('/opt/zakat/ml_engine/test_delete.pptx')
print("Successfully saved test_delete.pptx")
