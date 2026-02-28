UPDATE images
SET path = TRIM(LEADING 'public/' FROM TRIM(LEADING 'public\\' FROM path))
WHERE path LIKE 'public/%' OR path LIKE 'public\\%';